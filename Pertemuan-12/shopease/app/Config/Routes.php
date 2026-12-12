<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Public Storefront
$routes->get('/', 'HomeController::index');
$routes->get('catalog', 'ProductController::index');
$routes->get('product/(:segment)', 'ProductController::show/$1');

// 2. Authentication (Guest-only)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
});

// 3. Authenticated Shared Routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::updateProfile');
    $routes->post('profile/password', 'ProfileController::updatePassword');
});

// 4. Customer Routes (Dashboard, Cart, Checkout, Orders, Cancel Unpaid)
$routes->group('', ['filter' => ['auth', 'role:customer']], static function ($routes) {
    $routes->get('customer/dashboard', 'Customer\DashboardController::index');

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
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');
});

// 5. Operator Dashboard
$routes->get('operator/dashboard', 'Operator\DashboardController::index', ['filter' => ['auth', 'role:operator,administrator']]);

// 6. Administrator & Operator Fulfillment + Product/Stock CRUD (Pertemuan 12)
$routes->group('admin', ['filter' => ['auth', 'role:administrator,operator']], static function ($routes) {
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/(:num)', 'Admin\OrderController::show/$1');
    $routes->post('orders/(:num)/shipment', 'Admin\OrderController::updateShipment/$1');

    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products', 'Admin\ProductController::store');
    $routes->get('products/(:num)/edit', 'Admin\ProductController::edit/$1');
    $routes->post('products/(:num)/update', 'Admin\ProductController::update/$1');
    $routes->post('products/(:num)/delete', 'Admin\ProductController::delete/$1');
});

// 7. Administrator-Only Routes
$routes->group('admin', ['filter' => ['auth', 'role:administrator']], static function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users/(:num)/role', 'Admin\UserController::updateRole/$1');
    $routes->post('users/(:num)/toggle', 'Admin\UserController::toggleActive/$1');

    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->post('categories', 'Admin\CategoryController::store');
    $routes->post('categories/(:num)/update', 'Admin\CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1');

    $routes->post('orders/(:num)/verify-payment', 'Admin\OrderController::verifyPayment/$1');
    $routes->post('orders/(:num)/cancel', 'Admin\OrderController::cancelOrder/$1');
});
