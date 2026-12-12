<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();

        $allOrders = $orderModel->getWithSummary($userId)->findAll();
        $pending   = 0;
        $active    = 0;
        $completed = 0;

        foreach ($allOrders as $o) {
            if (in_array($o['order_status'], ['pending_payment', 'waiting_verification'], true)) {
                $pending++;
            } elseif (in_array($o['order_status'], ['processing', 'shipped'], true)) {
                $active++;
            } elseif ($o['order_status'] === 'completed') {
                $completed++;
            }
        }

        return view('customer/dashboard', $this->sharedViewData([
            'title'          => 'Dashboard Customer — ShopEase',
            'totalOrders'    => count($allOrders),
            'pendingOrders'  => $pending,
            'activeOrders'   => $active,
            'completedCount' => $completed,
            'recentOrders'   => array_slice($allOrders, 0, 5),
        ]));
    }
}
