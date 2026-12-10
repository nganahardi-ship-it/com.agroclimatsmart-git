<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::landing');
$routes->get('dashboard', 'Home::dashboard', ['filter' => 'auth']);
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::createAccount');
$routes->get('account/profile', 'Auth::profile', ['filter' => 'auth']);
$routes->post('account/profile', 'Auth::updateProfile', ['filter' => 'auth']);
$routes->get('account/security', 'Auth::security', ['filter' => 'auth']);
$routes->post('account/security', 'Auth::updatePassword', ['filter' => 'auth']);
$routes->post('account/delete', 'Auth::deleteAccount', ['filter' => 'auth']);
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);
$routes->post('actions/contact', 'FarmActions::contact', ['filter' => 'auth']);
$routes->post('actions/record/(:num)/update', 'FarmActions::update/$1', ['filter' => 'auth']);
$routes->post('actions/record/(:num)/delete', 'FarmActions::delete/$1', ['filter' => 'auth']);
$routes->post('actions/(:segment)', 'FarmActions::create/$1', ['filter' => 'auth']);
