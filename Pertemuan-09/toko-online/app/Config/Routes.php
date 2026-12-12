<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Publik & Katalog
$routes->get('/', 'TokoController::index');
$routes->get('barang/(:num)', 'TokoController::detail/$1');

// Keranjang & Checkout
$routes->post('keranjang/tambah/(:num)', 'TokoController::addToCart/$1');
$routes->get('keranjang', 'TokoController::cart');
$routes->post('keranjang/kosongkan', 'TokoController::clearCart');
$routes->get('pembayaran', 'TokoController::checkoutForm', ['filter' => 'auth']);
$routes->post('pembayaran/proses', 'TokoController::processOrder', ['filter' => 'auth']);

// Auth
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Admin Panel (role_id = 1)
$routes->group('admin', ['filter' => 'auth:1'], static function ($routes) {
    $routes->get('barang', 'Admin\BarangController::index');
    $routes->post('barang', 'Admin\BarangController::store');
    $routes->post('barang/(:num)/delete', 'Admin\BarangController::delete/$1');

    $routes->get('invoice', 'Admin\InvoiceController::index');
    $routes->get('invoice/(:num)', 'Admin\InvoiceController::detail/$1');
});
