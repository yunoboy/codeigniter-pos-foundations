<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\SaleModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $products = new ProductModel();
        $sales    = new SaleModel();

        return view('dashboard/index', [
            'productCount'  => (new ProductModel())->active()->countAllResults(),
            'customerCount' => (new CustomerModel())->countAllResults(),
            'staffCount'    => (new UserModel())->countAllResults(),
            'todayRevenue'  => $sales->totalRevenue(date('Y-m-d 00:00:00')),
            'lowStock'      => $products->active()
                ->where('stock_quantity <=', ProductModel::LOW_STOCK)
                ->orderBy('stock_quantity', 'ASC')
                ->findAll(),
            'recentSales'   => $sales->history(5),
        ]);
    }
}
