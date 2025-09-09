<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'LoginController::index');

// Auth
$routes->get('/login', 'LoginController::index');
$routes->post('/login/auth', 'LoginController::authenticate');
$routes->get('/logout', 'LoginController::logout');

// Register Admin
$routes->get('/register', 'RegisterController::index');
$routes->post('/register/save', 'RegisterController::save');

// Feedback form
$routes->get('/form', 'FormWP::create');
$routes->post('/feedback/save', 'FormWP::save');

$routes->get('/dashboard', 'Dashboard::index');

// API endpoints
$routes->get('api/stats', 'Api::stats');
$routes->get('api/datatable', 'Api::datatableData');
$routes->get('api/filter', 'Api::filter');

// Profile Management Routes (requires login)
$routes->group('profile', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'ProfileController::getProfile');
    $routes->post('update', 'ProfileController::updateProfile');
    $routes->post('delete', 'ProfileController::deleteAccount');
});