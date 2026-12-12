<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------
// Public Routes
// --------------------------------------------------------------------
$routes->get('/', 'HomeController::index');
$routes->get('cara-beli', 'HomeController::howToBuy');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// --------------------------------------------------------------------
// Authentication Routes
// --------------------------------------------------------------------
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('forgot-password', 'AuthController::processForgotPassword');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('reset-password/(:segment)', 'AuthController::processResetPassword/$1');

// --------------------------------------------------------------------
// Customer Portal (Authenticated)
// --------------------------------------------------------------------
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::customer');
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile', 'AuthController::updateProfile');

    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');

    $routes->post('payments', 'PaymentController::store');
    $routes->post('payments/(:segment)/simulate', 'PaymentController::simulate/$1');

    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::downloadPdf/$1');
});

// --------------------------------------------------------------------
// Ticket Officer Portal (Officer, Organizer, Super Admin)
// --------------------------------------------------------------------
$routes->group('officer', ['filter' => 'role:officer,organizer,super_admin'], static function ($routes) {
    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin/validate', 'ValidationController::validateQr');
});

// --------------------------------------------------------------------
// Management Portal (Super Admin & Event Organizer)
// --------------------------------------------------------------------
$routes->group('admin', ['filter' => 'role:super_admin,organizer'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin');

    // Events CRUD
    $routes->get('events', 'EventController::adminIndex');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->post('events/(:num)/delete', 'EventController::delete/$1');

    // Ticket Categories CRUD per Event
    $routes->get('events/(:num)/tickets', 'TicketController::index/$1');
    $routes->post('events/(:num)/tickets', 'TicketController::store/$1');
    $routes->post('events/(:num)/tickets/(:num)/update', 'TicketController::update/$1/$2');
    $routes->post('events/(:num)/tickets/(:num)/delete', 'TicketController::delete/$1/$2');

    // Bookings, Payments, E-Tickets, Check-in
    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::index');
    $routes->post('payments/(:segment)/verify', 'PaymentController::verifyManual/$1');
    $routes->get('tickets', 'ETicketController::adminIndex');
    $routes->get('checkin', 'ValidationController::index');

    // Reports & Export
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export/pdf', 'ReportController::exportPdf');
    $routes->get('reports/export/excel', 'ReportController::exportExcel');
});

// Super Admin Only Routes (User Management, Event Categories, System Settings)
$routes->group('admin', ['filter' => 'role:super_admin'], static function ($routes) {
    $routes->get('users', 'DashboardController::users');
    $routes->post('users', 'DashboardController::storeUser');
    $routes->post('users/(:num)/toggle', 'DashboardController::toggleUserStatus/$1');
    $routes->post('users/(:num)/delete', 'DashboardController::deleteUser/$1');

    $routes->get('categories', 'DashboardController::categories');
    $routes->post('categories', 'DashboardController::storeCategory');
    $routes->post('categories/(:num)/delete', 'DashboardController::deleteCategory/$1');

    $routes->get('settings', 'DashboardController::settings');
});

// --------------------------------------------------------------------
// Payment Gateway Webhook (No Auth Session, HMAC Signature Verified)
// --------------------------------------------------------------------
$routes->post('webhooks/payment', 'PaymentController::webhook');
