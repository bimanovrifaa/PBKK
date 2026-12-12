<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class OrderController extends BaseController
{
    public function index(): string
    {
        $status     = (string) $this->request->getGet('status');
        $orderModel = new OrderModel();
        $orders     = $orderModel->getWithSummary(null, $status !== '' ? $status : null)->paginate(12);

        return view('admin/orders/index', $this->sharedViewData([
            'title'          => 'Kelola Pesanan — ShopEase',
            'orders'         => $orders,
            'pager'          => $orderModel->pager,
            'selectedStatus' => $status,
        ]));
    }

    public function show(int $id)
    {
        $order = (new OrderModel())->findDetailed($id);
        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items    = (new OrderItemModel())->where('order_id', $id)->findAll();
        $payment  = (new PaymentModel())->where('order_id', $id)->first();
        $shipment = (new ShipmentModel())->where('order_id', $id)->first();

        return view('admin/orders/detail', $this->sharedViewData([
            'title'    => 'Detail Pesanan ' . $order['order_number'] . ' — Admin ShopEase',
            'order'    => $order,
            'items'    => $items,
            'payment'  => $payment,
            'shipment' => $shipment,
        ]));
    }

    public function verifyPayment(int $id)
    {
        // BR-007: Hanya administrator yang boleh memverifikasi pembayaran
        if (session()->get('user_role') !== 'administrator') {
            return redirect()->to('/admin/orders/' . $id)->with('error', 'Hanya administrator yang berwenang memverifikasi pembayaran.');
        }

        $decision = (string) $this->request->getPost('decision');
        if (! in_array($decision, ['verified', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Keputusan verifikasi tidak valid.');
        }

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('order_id', $id)->first();
        if (! $payment) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $paymentModel->update($payment['id'], [
            'payment_status' => $decision,
            'verified_by'    => (int) session()->get('user_id'),
            'verified_at'    => date('Y-m-d H:i:s'),
        ]);

        // Status pembayaran & status pesanan terpisah (BR-008)
        $nextOrderStatus = $decision === 'verified' ? 'processing' : 'pending_payment';
        (new OrderModel())->update($id, ['order_status' => $nextOrderStatus]);

        return redirect()->to('/admin/orders/' . $id)
            ->with('success', $decision === 'verified' ? 'Pembayaran diverifikasi. Pesanan masuk tahap diproses.' : 'Bukti pembayaran ditolak. Customer dapat mengunggah ulang.');
    }

    public function updateShipment(int $id)
    {
        $rules = [
            'courier'         => 'required|max_length[60]',
            'tracking_number' => 'required|max_length[80]',
            'shipment_status' => 'required|in_list[pending,packed,shipped,delivered]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $shipmentStatus = (string) $this->request->getPost('shipment_status');
        $shipmentModel  = new ShipmentModel();
        $shipment       = $shipmentModel->where('order_id', $id)->first();

        $updateData = [
            'courier'         => trim((string) $this->request->getPost('courier')),
            'tracking_number' => trim((string) $this->request->getPost('tracking_number')),
            'shipment_status' => $shipmentStatus,
        ];

        if ($shipmentStatus === 'shipped' && empty($shipment['shipped_at'])) {
            $updateData['shipped_at'] = date('Y-m-d H:i:s');
        }
        if ($shipmentStatus === 'delivered') {
            $updateData['delivered_at'] = date('Y-m-d H:i:s');
        }

        if ($shipment) {
            $shipmentModel->update($shipment['id'], $updateData);
        }

        if ($shipmentStatus === 'shipped') {
            (new OrderModel())->update($id, ['order_status' => 'shipped']);
        } elseif ($shipmentStatus === 'delivered') {
            (new OrderModel())->update($id, ['order_status' => 'completed']);
        } elseif ($shipmentStatus === 'packed') {
            (new OrderModel())->update($id, ['order_status' => 'processing']);
        }

        return redirect()->to('/admin/orders/' . $id)->with('success', 'Informasi pengiriman dan status pesanan diperbarui.');
    }

    public function cancelOrder(int $id)
    {
        if (session()->get('user_role') !== 'administrator') {
            return redirect()->to('/admin/orders/' . $id)->with('error', 'Hanya administrator yang dapat membatalkan pesanan.');
        }

        $order = (new OrderModel())->find($id);
        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        // BR-011: Jangan hapus fisik pesanan; ubah status menjadi cancelled
        (new OrderModel())->update($id, ['order_status' => 'cancelled']);
        return redirect()->to('/admin/orders/' . $id)->with('success', 'Pesanan ditandai dibatalkan.');
    }
}
