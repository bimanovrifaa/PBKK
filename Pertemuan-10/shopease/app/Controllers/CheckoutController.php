<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\ShipmentModel;
use Config\Database;

class CheckoutController extends BaseController
{
    private const FLAT_SHIPPING_COST = 15000.00;

    public function index()
    {
        $userId = (int) session()->get('user_id');
        $cart   = (new CartModel())->getOrCreateForUser($userId);
        $items  = (new CartItemModel())->getDetailedItems((int) $cart['id']);

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang Anda masih kosong.');
        }

        $subtotal = 0.0;
        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
            $subtotal += $item['subtotal'];
        }
        unset($item);

        $addresses = (new AddressModel())->getForUser($userId);

        return view('frontend/checkout', $this->sharedViewData([
            'title'        => 'Checkout — ShopEase',
            'items'        => $items,
            'addresses'    => $addresses,
            'subtotal'     => $subtotal,
            'shippingCost' => self::FLAT_SHIPPING_COST,
            'total'        => $subtotal + self::FLAT_SHIPPING_COST,
        ]));
    }

    public function storeAddress()
    {
        $rules = [
            'recipient_name' => 'required|min_length[3]|max_length[120]',
            'phone'          => 'required|min_length[8]|max_length[30]',
            'address'        => 'required|min_length[10]',
            'city'           => 'required|max_length[80]',
            'province'       => 'required|max_length[80]',
            'postal_code'    => 'required|max_length[12]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId       = (int) session()->get('user_id');
        $addressModel = new AddressModel();
        $hasExisting  = $addressModel->where('user_id', $userId)->countAllResults() > 0;

        $addressModel->insert([
            'user_id'        => $userId,
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone'          => trim((string) $this->request->getPost('phone')),
            'address'        => trim((string) $this->request->getPost('address')),
            'city'           => trim((string) $this->request->getPost('city')),
            'province'       => trim((string) $this->request->getPost('province')),
            'postal_code'    => trim((string) $this->request->getPost('postal_code')),
            'is_default'     => $hasExisting ? 0 : 1,
        ]);

        return redirect()->to('/checkout')->with('success', 'Alamat pengiriman baru berhasil disimpan.');
    }

    public function process()
    {
        $userId    = (int) session()->get('user_id');
        $addressId = (int) $this->request->getPost('address_id');
        $notes     = trim((string) $this->request->getPost('notes'));

        $address = (new AddressModel())
            ->where('id', $addressId)
            ->where('user_id', $userId)
            ->first();

        if (! $address) {
            return redirect()->to('/checkout')->with('error', 'Pilih alamat pengiriman yang valid.');
        }

        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();
        $cartItems     = $cartItemModel->where('cart_id', $cart['id'])->findAll();

        if (empty($cartItems)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong.');
        }

        $db           = Database::connect();
        $productModel = new ProductModel();
        $db->transBegin();

        try {
            $subtotal  = 0.0;
            $snapshots = [];

            // Validasi ulang stok & hitung total di sisi server (BR-003, BR-004, BR-005, BR-010)
            foreach ($cartItems as $ci) {
                $product = $productModel->find((int) $ci['product_id']);
                $qty     = (int) $ci['quantity'];

                if (! $product || $product['status'] !== 'active') {
                    throw new \RuntimeException('Salah satu produk di keranjang sudah tidak aktif.');
                }

                if ($qty < 1 || $qty > (int) $product['stock']) {
                    throw new \RuntimeException('Stok tidak mencukupi untuk produk: ' . $product['name'] . '.');
                }

                $price        = (float) $product['price'];
                $itemSubtotal = $price * $qty;
                $subtotal    += $itemSubtotal;

                $snapshots[] = [
                    'product_id'   => (int) $product['id'],
                    'product_name' => $product['name'],
                    'price'        => $price,
                    'quantity'     => $qty,
                    'subtotal'     => $itemSubtotal,
                    'new_stock'    => (int) $product['stock'] - $qty,
                ];
            }

            $shippingCost = self::FLAT_SHIPPING_COST;
            $total        = $subtotal + $shippingCost;
            $orderNumber  = 'SE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $orderId = (new OrderModel())->insert([
                'user_id'       => $userId,
                'address_id'    => $addressId,
                'order_number'  => $orderNumber,
                'order_date'    => date('Y-m-d H:i:s'),
                'subtotal'      => $subtotal,
                'shipping_cost' => $shippingCost,
                'total'         => $total,
                'order_status'  => 'pending_payment',
                'notes'         => $notes !== '' ? $notes : null,
            ], true);

            $orderItemModel = new OrderItemModel();
            foreach ($snapshots as $snap) {
                $orderItemModel->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $snap['product_id'],
                    'product_name' => $snap['product_name'],
                    'price'        => $snap['price'],
                    'quantity'     => $snap['quantity'],
                    'subtotal'     => $snap['subtotal'],
                ]);

                // Pengurangan stok dalam transaksi (BR-009, BR-010)
                $productModel->update($snap['product_id'], ['stock' => $snap['new_stock']]);
            }

            (new PaymentModel())->insert([
                'order_id'       => $orderId,
                'method'         => 'Transfer Bank Manual',
                'amount'         => $total,
                'payment_status' => 'unpaid',
            ]);

            (new ShipmentModel())->insert([
                'order_id'        => $orderId,
                'shipment_status' => 'pending',
            ]);

            $cartItemModel->where('cart_id', $cart['id'])->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal disimpan.');
            }

            $db->transCommit();
            return redirect()->to('/orders/' . $orderId)
                ->with('success', 'Pesanan ' . $orderNumber . ' berhasil dibuat. Silakan unggah bukti pembayaran.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to('/checkout')->with('error', $e->getMessage());
        }
    }
}
