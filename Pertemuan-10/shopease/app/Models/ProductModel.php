<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'status',
    ];

    public function activeCatalogBuilder(?string $search = null, ?int $categoryId = null, ?string $sort = null): self
    {
        $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('categories.is_active', 1);

        if ($search !== null && trim($search) !== '') {
            $kw = trim($search);
            $this->groupStart()
                ->like('products.name', $kw)
                ->orLike('products.description', $kw)
                ->groupEnd();
        }

        if ($categoryId !== null && $categoryId > 0) {
            $this->where('products.category_id', $categoryId);
        }

        match ($sort) {
            'price_asc'  => $this->orderBy('products.price', 'ASC'),
            'price_desc' => $this->orderBy('products.price', 'DESC'),
            'name_asc'   => $this->orderBy('products.name', 'ASC'),
            default      => $this->orderBy('products.created_at', 'DESC'),
        };

        return $this;
    }

    public function findActiveBySlug(string $slug): ?array
    {
        return $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.slug', $slug)
            ->where('products.status', 'active')
            ->first();
    }
}
