<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id',
        'address_id',
        'order_number',
        'order_date',
        'subtotal',
        'shipping_cost',
        'total',
        'order_status',
        'notes',
    ];

    public function getWithSummary(?int $userId = null, ?string $status = null): self
    {
        $this->select('orders.*, users.name AS customer_name, users.email AS customer_email, payments.payment_status, shipments.shipment_status, shipments.courier, shipments.tracking_number')
            ->join('users', 'users.id = orders.user_id')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('shipments', 'shipments.order_id = orders.id', 'left')
            ->orderBy('orders.order_date', 'DESC');

        if ($userId !== null) {
            $this->where('orders.user_id', $userId);
        }

        if ($status !== null && $status !== '') {
            $this->where('orders.order_status', $status);
        }

        return $this;
    }

    public function findDetailed(int $orderId): ?array
    {
        return $this->select('orders.*, users.name AS customer_name, users.email AS customer_email, addresses.recipient_name, addresses.phone AS recipient_phone, addresses.address, addresses.city, addresses.province, addresses.postal_code')
            ->join('users', 'users.id = orders.user_id')
            ->join('addresses', 'addresses.id = orders.address_id')
            ->where('orders.id', $orderId)
            ->first();
    }
}
