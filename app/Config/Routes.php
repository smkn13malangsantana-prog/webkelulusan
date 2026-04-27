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
//route siswa
$routes->get('/adm/siswa', 'Admin\Siswa::index');
$routes->get('/adm/siswa/tambah', 'Admin\Siswa::tambah');
$routes->post('/adm/siswa/simpan', 'Admin\Siswa::simpan');
$routes->get('/adm/siswa/edit/(:num)', 'Admin\Siswa::edit/$1');
$routes->post('/adm/siswa/update/(:num)', 'Admin\Siswa::update/$1');
$routes->get('/adm/siswa/hapus/(:num)', 'Admin\Siswa::hapus/$1');
$routes->post('/adm/siswa/import', 'Admin\Siswa::import');

$routes->post('/adm/siswa/hapus-multiple', 'Admin\Siswa::hapusMultiple');
$routes->get('/adm/siswa/template', 'Admin\Siswa::downloadTemplate');
$routes->post('/adm/siswa/import-excel', 'Admin\Siswa::importExcel');