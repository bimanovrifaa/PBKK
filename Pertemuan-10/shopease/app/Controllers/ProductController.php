<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $search     = (string) $this->request->getGet('q');
        $categoryId = (int) $this->request->getGet('category');
        $sort       = (string) $this->request->getGet('sort');

        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $products = $productModel
            ->activeCatalogBuilder($search, $categoryId ?: null, $sort)
            ->paginate(8);

        return view('frontend/catalog', $this->sharedViewData([
            'title'            => 'Katalog Produk — ShopEase',
            'products'         => $products,
            'pager'            => $productModel->pager,
            'categories'       => $categoryModel->getActiveCategories(),
            'search'           => $search,
            'selectedCategory' => $categoryId,
            'selectedSort'     => $sort,
        ]));
    }

    public function show(string $slug): string
    {
        $product = (new ProductModel())->findActiveBySlug($slug);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sedang nonaktif.');
        }

        return view('frontend/product_detail', $this->sharedViewData([
            'title'   => $product['name'] . ' — ShopEase',
            'product' => $product,
        ]));
    }
}
