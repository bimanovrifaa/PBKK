<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use Config\Database;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $db           = Database::connect();
        $productModel = new ProductModel();
        $userModel    = new UserModel();
        $orderModel   = new OrderModel();

        $totalProducts  = $productModel->countAllResults();
        $totalCustomers = $userModel->where('role', 'customer')->countAllResults();
        $totalOrders    = $orderModel->countAllResults();

        $salesRow = $db->table('orders')
            ->selectSum('total', 'revenue')
            ->whereIn('order_status', ['processing', 'shipped', 'completed'])
            ->get()
            ->getRowArray();

        $recentOrders = (new OrderModel())->getWithSummary()->findAll(8);

        // Laporan ringkas per status (FR-019)
        $statusBreakdown = $db->table('orders')
            ->select('order_status, COUNT(*) AS order_count, COALESCE(SUM(total), 0) AS total_amount')
            ->groupBy('order_status')
            ->get()
            ->getResultArray();

        return view('admin/dashboard', $this->sharedViewData([
            'title'           => 'Admin Dashboard — ShopEase',
            'totalProducts'   => $totalProducts,
            'totalCustomers'  => $totalCustomers,
            'totalOrders'     => $totalOrders,
            'totalRevenue'    => (float) ($salesRow['revenue'] ?? 0),
            'recentOrders'    => $recentOrders,
            'statusBreakdown' => $statusBreakdown,
        ]));
    }
}
