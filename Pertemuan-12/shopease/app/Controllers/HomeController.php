<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $categories = $categoryModel->getActiveCategories();
        $featured   = $productModel->activeCatalogBuilder()->findAll(8);

        return view('frontend/home', $this->sharedViewData([
            'title'      => 'ShopEase — Toko Online',
            'categories' => $categories,
            'products'   => $featured,
        ]));
    }
}
