<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $orderModel   = new OrderModel();
        $productModel = new ProductModel();

        $toPackCount   = $orderModel->where('order_status', 'processing')->countAllResults();
        $shippedCount  = (new OrderModel())->where('order_status', 'shipped')->countAllResults();
        $lowStockItems = $productModel->where('status', 'active')->where('stock <=', 10)->orderBy('stock', 'ASC')->findAll(6);
        $queueOrders   = (new OrderModel())->getWithSummary()->whereIn('orders.order_status', ['waiting_verification', 'processing', 'shipped'])->findAll(10);

        return view('operator/dashboard', $this->sharedViewData([
            'title'         => 'Dashboard Operator — ShopEase',
            'toPackCount'   => $toPackCount,
            'shippedCount'  => $shippedCount,
            'lowStockCount' => count($lowStockItems),
            'totalProducts' => (new ProductModel())->countAllResults(),
            'lowStockItems' => $lowStockItems,
            'queueOrders'   => $queueOrders,
        ]));
    }
}
