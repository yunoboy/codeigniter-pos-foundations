<?php

/**
 * Small view helpers shared by every page.
 * Loaded for all controllers in BaseController::$helpers.
 */

if (! function_exists('peso')) {
    /**
     * Formats a number as Philippine pesos, e.g. 1234.5 -> ₱1,234.50
     */
    function peso($amount): string
    {
        return '₱' . number_format((float) $amount, 2);
    }
}

if (! function_exists('field_error')) {
    /**
     * Prints the validation error for one form field, if there is one.
     */
    function field_error(array $errors, string $field): string
    {
        if (! isset($errors[$field])) {
            return '';
        }

        return '<p class="field-error">' . esc($errors[$field]) . '</p>';
    }
}

if (! function_exists('upload_url')) {
    /**
     * URL of an uploaded image, or the placeholder image when there is none.
     */
    function upload_url(string $folder, ?string $filename): string
    {
        $file = ($filename !== null && $filename !== '') ? rawurlencode($filename) : 'placeholder.svg';

        return base_url('uploads/' . $folder . '/' . $file);
    }
}

if (! function_exists('current_user')) {
    /**
     * The logged-in staff member's session data, or null when logged out.
     */
    function current_user(): ?array
    {
        if (! session()->has('user_id')) {
            return null;
        }

        return [
            'id'        => (int) session('user_id'),
            'username'  => session('username'),
            'full_name' => session('full_name'),
        ];
    }
}
