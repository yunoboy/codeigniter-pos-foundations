<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

/**
 * Prepares uploaded images for display and stores them safely.
 *
 * - The image is re-drawn by the GD image library, cropped and resized, and saved as a new file.
 *   This removes anything hidden inside the original upload.
 * - The saved file gets a random name, so users cannot pick or guess file names.
 * - Only the file name is stored in the database.
 *
 * Used by both product images and staff avatars.
 */
class ImageUploader
{
    /**
     * Validation rules for an optional image field (JPG or PNG, max 2 MB).
     */
    public static function rules(string $field, string $label): array
    {
        return [
            $field => [
                'label'  => $label,
                'rules'  => "is_image[{$field}]|mime_in[{$field},image/jpg,image/jpeg,image/png]"
                    . "|ext_in[{$field},jpg,jpeg,png]|max_size[{$field},2048]|max_dims[{$field},5000,5000]",
                'errors' => [
                    'is_image' => 'The selected file must be an image.',
                    'mime_in'  => "The {$label} must be a JPG or PNG file.",
                    'ext_in'   => "The {$label} must be a JPG or PNG file.",
                    'max_size' => "The {$label} must not be larger than 2 MB.",
                    'max_dims' => "The {$label} must not be larger than 5000 x 5000 pixels.",
                ],
            ],
        ];
    }

    /**
     * True when the user actually chose a file in the form.
     */
    public static function wasChosen(?UploadedFile $file): bool
    {
        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * Crops/resizes the upload to $width x $height and saves it in public/uploads/{folder}.
     *
     * @return string the new file name
     */
    public function store(UploadedFile $file, string $folder, int $width, int $height): string
    {
        if (! $file->isValid()) {
            throw new RuntimeException($file->getErrorString());
        }

        $directory = $this->directory($folder);
        $extension = $file->guessExtension() === 'png' ? 'png' : 'jpg';
        $filename  = bin2hex(random_bytes(16)) . '.' . $extension;

        service('image')
            ->withFile($file->getTempName())
            ->fit($width, $height, 'center')
            ->save($directory . $filename, 85);

        return $filename;
    }

    /**
     * Deletes an old image when it is replaced or its record is deleted.
     */
    public function delete(string $folder, ?string $filename): void
    {
        if ($filename === null || $filename === '' || basename($filename) !== $filename) {
            return;
        }

        $path = $this->directory($folder) . $filename;

        if (is_file($path)) {
            unlink($path);
        }
    }

    private function directory(string $folder): string
    {
        $directory = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR;

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create the upload folder.');
        }

        return $directory;
    }
}
