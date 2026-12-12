<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $orders     = $orderModel->getWithSummary($userId)->paginate(10);

        return view('frontend/orders', $this->sharedViewData([
            'title'  => 'Riwayat Pesanan — ShopEase',
            'orders' => $orders,
            'pager'  => $orderModel->pager,
        ]));
    }

    public function show(int $id): string
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel())->findDetailed($id);

        // BR-006: Customer hanya dapat melihat pesanan miliknya sendiri
        if (! $order || (int) $order['user_id'] !== $userId) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $items    = (new OrderItemModel())->where('order_id', $id)->findAll();
        $payment  = (new PaymentModel())->where('order_id', $id)->first();
        $shipment = (new ShipmentModel())->where('order_id', $id)->first();

        return view('frontend/order_detail', $this->sharedViewData([
            'title'    => 'Pesanan ' . $order['order_number'] . ' — ShopEase',
            'order'    => $order,
            'items'    => $items,
            'payment'  => $payment,
            'shipment' => $shipment,
        ]));
    }

    public function uploadPayment(int $id)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel())->find($id);

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($order['order_status'], ['pending_payment', 'waiting_verification'], true)) {
            return redirect()->to('/orders/' . $id)->with('error', 'Status pesanan tidak memungkinkan unggah bukti pembayaran.');
        }

        $rules = [
            'method' => 'required|max_length[60]',
            'proof'  => 'uploaded[proof]|max_size[proof,2048]|ext_in[proof,jpg,jpeg,png,webp,pdf]|mime_in[proof,image/jpeg,image/png,image/webp,application/pdf]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('proof');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'File bukti pembayaran tidak valid.');
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/payments', $newName);

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('order_id', $id)->first();

        if ($payment) {
            $paymentModel->update($payment['id'], [
                'method'         => trim((string) $this->request->getPost('method')),
                'proof_file'     => $newName,
                'payment_status' => 'submitted',
                'verified_by'    => null,
                'verified_at'    => null,
            ]);
        }

        (new OrderModel())->update($id, ['order_status' => 'waiting_verification']);

        return redirect()->to('/orders/' . $id)->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function confirmComplete(int $id)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel())->find($id);

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['order_status'] !== 'shipped') {
            return redirect()->to('/orders/' . $id)->with('error', 'Pesanan hanya bisa diselesaikan setelah berstatus dikirim.');
        }

        (new OrderModel())->update($id, ['order_status' => 'completed']);
        $shipmentModel = new ShipmentModel();
        $shipment      = $shipmentModel->where('order_id', $id)->first();
        if ($shipment) {
            $shipmentModel->update($shipment['id'], [
                'shipment_status' => 'delivered',
                'delivered_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/orders/' . $id)->with('success', 'Terima kasih. Pesanan telah ditandai selesai.');
    }

    public function cancel(int $id)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel())->find($id);

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['order_status'] !== 'pending_payment') {
            return redirect()->to('/orders/' . $id)->with('error', 'Hanya pesanan yang belum dibayar yang dapat dibatalkan.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $items        = (new OrderItemModel())->where('order_id', $id)->findAll();
            $productModel = new \App\Models\ProductModel();

            // Kembalikan stok produk secara atomik saat pesanan dibatalkan
            foreach ($items as $item) {
                $product = $productModel->find((int) $item['product_id']);
                if ($product) {
                    $productModel->update($product['id'], [
                        'stock' => (int) $product['stock'] + (int) $item['quantity'],
                    ]);
                }
            }

            (new OrderModel())->update($id, ['order_status' => 'cancelled']);
            $db->transCommit();

            return redirect()->to('/orders/' . $id)->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to('/orders/' . $id)->with('error', 'Gagal membatalkan pesanan.');
        }
    }
}
