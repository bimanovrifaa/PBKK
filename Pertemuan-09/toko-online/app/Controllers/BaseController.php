<?php

namespace App\Controllers;

use CodeIgniter\Controller;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['form', 'url', 'toko'];

    protected const KATEGORI_LIST = [
        'Elektronik',
        'Pakaian Pria',
        'Pakaian Wanita',
        'Pakaian Anak',
        'Peralatan Olahraga',
    ];

    protected function cartCount(): int
    {
        $cart = (array) (session()->get('toko_cart') ?? []);
        return array_sum(array_column($cart, 'qty'));
    }
}
