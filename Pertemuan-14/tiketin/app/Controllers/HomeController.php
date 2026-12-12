<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        $categoryModel = new EventCategoryModel();
        $eventModel    = new EventModel();

        $activeCategory = $this->request->getGet('kategori');
        $search         = $this->request->getGet('q');

        return view('home/index', [
            'title'          => 'TIKETIN – Platform Pemesanan Tiket Event Terpercaya',
            'categories'     => $categoryModel->findAll(),
            'events'         => $eventModel->getPublishedEvents($search, $activeCategory, 8),
            'activeCategory' => $activeCategory,
            'search'         => $search,
        ]);
    }

    public function howToBuy()
    {
        return view('home/how_to_buy', [
            'title' => 'Cara Beli Tiket – TIKETIN',
        ]);
    }
}
