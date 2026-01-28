<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'MahasiswaController::index');

$routes->group('mahasiswa', function($routes) {
  $routes->get('/', 'MahasiswaController::index');
  $routes->get('create', 'MahasiswaController::create');
  $routes->post('store', 'MahasiswaController::store');
  $routes->get('edit/(:num)', 'MahasiswaController::edit/$1');
  $routes->post('update/(:num)', 'MahasiswaController::update/$1');
  $routes->get('delete/(:num)', 'MahasiswaController::delete/$1');
});