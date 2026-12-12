<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Storefront
$routes->get('/', 'HomeController::index');
$routes->get('catalog', 'ProductController::index');
$routes->get('product/(:segment)', 'ProductController::show/$1');

// Authentication
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Customer Routes (RBAC: customer)
$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');

    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/address', 'CheckoutController::storeAddress');
    $routes->post('checkout/process', 'CheckoutController::process');

    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::uploadPayment/$1');
    $routes->post('orders/(:num)/complete', 'OrderController::confirmComplete/$1');
});

// Admin & Operator Order Fulfillment (RBAC: administrator, operator)
$routes->group('admin', ['filter' => 'auth:administrator,operator'], static function ($routes) {
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/(:num)', 'Admin\OrderController::show/$1');
    $routes->post('orders/(:num)/shipment', 'Admin\OrderController::updateShipment/$1');
});

// Administrator-Only Routes (RBAC: administrator)
$routes->group('admin', ['filter' => 'auth:administrator'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->post('categories', 'Admin\CategoryController::store');
    $routes->post('categories/(:num)/update', 'Admin\CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1');

    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products', 'Admin\ProductController::store');
    $routes->get('products/(:num)/edit', 'Admin\ProductController::edit/$1');
    $routes->post('products/(:num)/update', 'Admin\ProductController::update/$1');
    $routes->post('products/(:num)/delete', 'Admin\ProductController::delete/$1');

    $routes->post('orders/(:num)/verify-payment', 'Admin\OrderController::verifyPayment/$1');
    $routes->post('orders/(:num)/cancel', 'Admin\OrderController::cancelOrder/$1');
});
