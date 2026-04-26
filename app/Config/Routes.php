<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Landing::index');
$routes->get('/testdb', 'TestDB::index');
$routes->post('/cek', 'Landing::cek');
$routes->get('/adm', 'Admin\Auth::login');
$routes->post('/adm/login', 'Admin\Auth::doLogin');
$routes->get('/adm/dashboard', 'Admin\Dashboard::index');
$routes->get('/adm/logout', 'Admin\Auth::logout');