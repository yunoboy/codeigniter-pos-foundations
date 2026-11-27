<?php

namespace App\Controllers;

use App\Exceptions\SaleRejectedException;
use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\SaleModel;

class Sales extends BaseController
{
    /**
     * GET /sales - Sales History
     */
    public function index(): string
    {
        $sales = new SaleModel();

        return view('sales/index', [
            'sales'   => $sales->history(),
            'revenue' => $sales->totalRevenue(),
        ]);
    }

    /**
     * GET /sales/new - Record Sale form
     */
    public function new(): string
    {
        return $this->form(['product_id' => '', 'customer_id' => '', 'quantity' => '1']);
    }

    /**
     * POST /sales - save the sale and lower the stock
     */
    public function create()
    {
        $input = [
            'product_id'  => (string) $this->request->getPost('product_id'),
            'customer_id' => (string) $this->request->getPost('customer_id'),
            'quantity'    => trim((string) $this->request->getPost('quantity')),
        ];

        $rules = [
            'product_id' => [
                'label'  => 'product',
                'rules'  => 'required|is_natural_no_zero|is_not_unique[products.id]',
                'errors' => ['required' => 'Please choose a product.', 'is_not_unique' => 'Please choose a valid product.'],
            ],
            'customer_id' => [
                'label'  => 'customer',
                'rules'  => 'permit_empty|is_natural_no_zero|is_not_unique[customers.id]',
                'errors' => ['is_not_unique' => 'Please choose a valid customer.'],
            ],
            'quantity' => [
                'rules'  => 'required|is_natural_no_zero|less_than_equal_to[10000]',
                'errors' => ['is_natural_no_zero' => 'The quantity must be a whole number of at least 1.'],
            ],
        ];

        if (! $this->validateData($input, $rules)) {
            return $this->form($input, $this->validator->getErrors());
        }

        try {
            (new SaleModel())->record(
                (int) $input['product_id'],
                $input['customer_id'] === '' ? null : (int) $input['customer_id'],
                $this->currentUserId(),
                (int) $input['quantity']
            );
        } catch (SaleRejectedException $e) {
            return $this->form($input, ['quantity' => $e->getMessage()], $e->getMessage());
        }

        $product = (new ProductModel())->find((int) $input['product_id']);

        return redirect()->to(site_url('sales'))->with('success', sprintf(
            'Sale recorded: %d x %s. Stock left: %d.',
            (int) $input['quantity'],
            $product['name'],
            (int) $product['stock_quantity']
        ));
    }

    private function form(array $sale, array $errors = [], ?string $alert = null): string
    {
        return view('sales/new', [
            'sale'      => $sale,
            'products'  => (new ProductModel())->sellable(),
            'customers' => (new CustomerModel())->orderBy('full_name', 'ASC')->findAll(),
            'errors'    => $errors,
            'alert'     => $alert,
        ]);
    }
}
