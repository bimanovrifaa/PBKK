<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table         = 'cart_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['cart_id', 'product_id', 'quantity'];

    public function getDetailedItems(int $cartId): array
    {
        return $this->select('cart_items.*, products.name, products.slug, products.price, products.stock, products.image, products.status')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('cart_items.cart_id', $cartId)
            ->orderBy('cart_items.created_at', 'DESC')
            ->findAll();
    }

    public function countUserCartQuantity(int $userId): int
    {
        $row = $this->selectSum('cart_items.quantity', 'total_qty')
            ->join('carts', 'carts.id = cart_items.cart_id')
            ->where('carts.user_id', $userId)
            ->first();

        return (int) ($row['total_qty'] ?? 0);
    }
}
