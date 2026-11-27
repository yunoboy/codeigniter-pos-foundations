<?php

namespace App\Controllers;

use App\Libraries\ImageUploader;
use App\Models\ProductModel;

class Products extends BaseController
{
    private const IMAGE_FOLDER = 'products';

    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    /**
     * GET /products            - active products
     * GET /products?archived=1 - archived products
     */
    public function index(): string
    {
        $showArchived = $this->request->getGet('archived') === '1';
        $query = $showArchived ? $this->products->archived() : $this->products->active();

        return view('products/index', [
            'products'     => $query->orderBy('name', 'ASC')->findAll(),
            'showArchived' => $showArchived,
        ]);
    }

    public function new(): string
    {
        return $this->form(['name' => '', 'price' => '', 'stock_quantity' => '0', 'image' => null]);
    }

    public function create()
    {
        $product = $this->input();

        if (! $this->validateProduct($product)) {
            return $this->form($product, $this->validator->getErrors());
        }

        $image = $this->request->getFile('image');
        if (ImageUploader::wasChosen($image)) {
            $product['image'] = (new ImageUploader())->store($image, self::IMAGE_FOLDER, 400, 400);
        }

        $product['created_at'] = date('Y-m-d H:i:s');
        $this->products->insert($product);

        return redirect()->to(site_url('products'))->with('success', 'Product added.');
    }

    public function edit(int $id): string
    {
        return $this->form($this->findOrFail($this->products, $id, 'Product'));
    }

    public function update(int $id)
    {
        $existing = $this->findOrFail($this->products, $id, 'Product');
        $product  = $this->input();

        if (! $this->validateProduct($product)) {
            return $this->form(array_merge($existing, $product), $this->validator->getErrors());
        }

        $image = $this->request->getFile('image');
        if (ImageUploader::wasChosen($image)) {
            $uploader = new ImageUploader();
            $product['image'] = $uploader->store($image, self::IMAGE_FOLDER, 400, 400);
            $uploader->delete(self::IMAGE_FOLDER, $existing['image']);
        }

        $this->products->update($id, $product);

        return redirect()->to(site_url('products'))->with('success', 'Product updated.');
    }

    /**
     * POST /products/{id}/delete
     * A product with no sales is deleted. A product that was already sold is archived instead,
     * so the sales history still shows which product was sold.
     */
    public function delete(int $id)
    {
        $product = $this->findOrFail($this->products, $id, 'Product');

        if ($this->products->hasSales($id)) {
            $this->products->update($id, ['archived_at' => date('Y-m-d H:i:s')]);

            return redirect()->to(site_url('products'))
                ->with('success', $product['name'] . ' already has sales, so it was archived instead of deleted. It will not appear on the Record Sale page.');
        }

        $this->products->delete($id);
        (new ImageUploader())->delete(self::IMAGE_FOLDER, $product['image']);

        return redirect()->to(site_url('products'))->with('success', $product['name'] . ' was deleted.');
    }

    /**
     * POST /products/{id}/restore - brings an archived product back.
     */
    public function restore(int $id)
    {
        $product = $this->findOrFail($this->products, $id, 'Product');
        $this->products->update($id, ['archived_at' => null]);

        return redirect()->to(site_url('products'))->with('success', $product['name'] . ' was restored.');
    }

    private function input(): array
    {
        return [
            'name'           => trim((string) $this->request->getPost('name')),
            'price'          => trim((string) $this->request->getPost('price')),
            'stock_quantity' => trim((string) $this->request->getPost('stock_quantity')),
        ];
    }

    private function validateProduct(array $product): bool
    {
        $rules = [
            'name'           => 'required|max_length[100]',
            'price'          => 'required|decimal|greater_than_equal_to[0]|less_than[100000000]',
            'stock_quantity' => [
                'label'  => 'stock quantity',
                'rules'  => 'required|is_natural|less_than_equal_to[1000000]',
                'errors' => ['is_natural' => 'The stock quantity must be a whole number, 0 or more.'],
            ],
        ];

        if (ImageUploader::wasChosen($this->request->getFile('image'))) {
            $rules += ImageUploader::rules('image', 'product image');
        }

        return $this->validateData($product, $rules);
    }

    private function form(array $product, array $errors = []): string
    {
        $isNew = empty($product['id']);

        return view('products/form', [
            'title'       => $isNew ? 'Add Product' : 'Edit Product',
            'action'      => $isNew ? site_url('products') : site_url('products/' . $product['id']),
            'submitLabel' => $isNew ? 'Add Product' : 'Save Changes',
            'product'     => $product,
            'errors'      => $errors,
        ]);
    }
}
