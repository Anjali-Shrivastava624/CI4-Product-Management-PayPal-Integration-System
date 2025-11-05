<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home route
$routes->get('/', 'Home::index');

// Authentication routes
$routes->group('auth', function($routes) {
    $routes->match(['get', 'post'], 'register', 'Auth::register');
    $routes->match(['get', 'post'], 'login', 'Auth::login');
    $routes->get('logout', 'Auth::logout');
});

// Dashboard route (protected)
$routes->get('dashboard', 'Dashboard::index');
$routes->get('dashboard/(:any)', 'Dashboard::$1');

// Product CRUD
$routes->get('products', 'Products::index');
$routes->get('products/create', 'Products::create');
$routes->post('products', 'Products::store');
$routes->get('products/(:num)', 'Products::show/$1');
$routes->get('products/(:num)/edit', 'Products::edit/$1');
$routes->put('products/(:num)', 'Products::update/$1');
$routes->delete('products/(:num)', 'Products::delete/$1');

// PayPal endpoints
$routes->post('payments/create-order', 'Payments::createOrder');
$routes->post('payments/capture-order', 'Payments::captureOrder');
$routes->get('payments/success', 'Payments::success');
$routes->get('payments/cancel', 'Payments::cancel');

// Orders/My Purchases
$routes->get('orders', 'Orders::index');