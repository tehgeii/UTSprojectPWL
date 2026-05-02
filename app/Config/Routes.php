<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// ==================== ROUTES UNTUK GUEST (BELUM LOGIN) ====================
$routes->group('', ['filter' => 'guest'], function($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::doLogin');
});

// ==================== ROUTES UNTUK SEMUA USER YANG SUDAH LOGIN ====================
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Halaman umum (bisa diakses Admin & User)
    $routes->get('/', 'Home::index');
    $routes->get('home', 'Home::index');
    $routes->get('about', 'About::index');
    $routes->get('services', 'Services::index');
    $routes->get('contact', 'Contact::index');
    $routes->get('logout', 'AuthController::logout');
    
    // Halaman khusus User (Non-Admin)
    $routes->get('profile', 'UserController::profile', ['filter' => 'role:user']);
});

// ==================== ROUTES KHUSUS ADMIN ====================
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard', ['filter' => 'role:admin']);
    $routes->get('users', 'AdminController::users', ['filter' => 'role:admin']);
    $routes->get('settings', 'AdminController::settings', ['filter' => 'role:admin']);
});