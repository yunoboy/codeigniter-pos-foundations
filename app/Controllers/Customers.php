<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Customers extends BaseController
{
    private CustomerModel $customers;

    public function __construct()
    {
        $this->customers = new CustomerModel();
    }

    public function index(): string
    {
        return view('customers/index', [
            'customers' => $this->customers->orderBy('full_name', 'ASC')->findAll(),
        ]);
    }

    public function new(): string
    {
        return $this->form(['full_name' => '', 'email' => '', 'phone' => '']);
    }

    public function create()
    {
        $customer = $this->input();

        if (! $this->validateData($customer, $this->rules())) {
            return $this->form($customer, $this->validator->getErrors());
        }

        $customer['created_at'] = date('Y-m-d H:i:s');
        $this->customers->insert($customer);

        return redirect()->to(site_url('customers'))->with('success', 'Customer added.');
    }

    public function edit(int $id): string
    {
        return $this->form($this->findOrFail($this->customers, $id, 'Customer'));
    }

    public function update(int $id)
    {
        $existing = $this->findOrFail($this->customers, $id, 'Customer');
        $customer = $this->input();

        if (! $this->validateData($customer, $this->rules())) {
            return $this->form(array_merge($existing, $customer), $this->validator->getErrors());
        }

        $this->customers->update($id, $customer);

        return redirect()->to(site_url('customers'))->with('success', 'Customer updated.');
    }

    /**
     * POST /customers/{id}/delete
     * A customer who already bought something is kept so the sales history stays complete.
     */
    public function delete(int $id)
    {
        $customer = $this->findOrFail($this->customers, $id, 'Customer');
        $sales    = $this->customers->salesCount($id);

        if ($sales > 0) {
            return redirect()->to(site_url('customers'))
                ->with('error', $customer['full_name'] . ' has ' . $sales . ' sale(s) in the sales history and cannot be deleted.');
        }

        $this->customers->delete($id);

        return redirect()->to(site_url('customers'))->with('success', $customer['full_name'] . ' was deleted.');
    }

    private function input(): array
    {
        return [
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'email'     => trim((string) $this->request->getPost('email')),
            'phone'     => trim((string) $this->request->getPost('phone')),
        ];
    }

    private function rules(): array
    {
        return [
            'full_name' => ['label' => 'full name', 'rules' => 'required|max_length[100]'],
            'email'     => 'required|valid_email|max_length[100]',
            'phone'     => [
                'rules'  => 'permit_empty|max_length[20]|regex_match[/^[0-9+\-\s()]+$/]',
                'errors' => ['regex_match' => 'The phone may only contain numbers, spaces, +, - and brackets.'],
            ],
        ];
    }

    private function form(array $customer, array $errors = []): string
    {
        $isNew = empty($customer['id']);

        return view('customers/form', [
            'title'       => $isNew ? 'Add Customer' : 'Edit Customer',
            'action'      => $isNew ? site_url('customers') : site_url('customers/' . $customer['id']),
            'submitLabel' => $isNew ? 'Add Customer' : 'Save Changes',
            'customer'    => $customer,
            'errors'      => $errors,
        ]);
    }
}
