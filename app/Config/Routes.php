<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------
// Public pages
// ---------------------------------------------------------------
$routes->get('/', 'Pages::home');
$routes->get('about', 'Pages::about');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// ---------------------------------------------------------------
// Management pages: only a logged-in staff member can open these.
// The 'auth' filter (App\Filters\AuthFilter) redirects everyone else to /login.
// ---------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Products, customers and staff share the same CRUD route pattern.
    foreach (['products' => 'Products', 'customers' => 'Customers', 'users' => 'Users'] as $uri => $controller) {
        $routes->get($uri, "{$controller}::index");
        $routes->get("{$uri}/new", "{$controller}::new");
        $routes->post($uri, "{$controller}::create");
        $routes->get("{$uri}/(:num)/edit", "{$controller}::edit/$1");
        $routes->post("{$uri}/(:num)", "{$controller}::update/$1");
        $routes->post("{$uri}/(:num)/delete", "{$controller}::delete/$1");
    }

    $routes->post('products/(:num)/restore', 'Products::restore/$1');

    // Sales
    $routes->get('sales', 'Sales::index');
    $routes->get('sales/new', 'Sales::new');
    $routes->post('sales', 'Sales::create');
});
