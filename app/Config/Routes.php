<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
|--------------------------------------------------------------------------
| Router Setup
|--------------------------------------------------------------------------
*/

$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

$routes->get('/', 'Home::index');
$routes->get('/akun1', 'Akun1::index');
$routes->get('/akun1/new', 'Akun1::new');
$routes->post('/akun1', 'Akun1::store');
$routes->get('akun1/edit/(:num)', 'Akun1::edit/$1');
$routes->put('/akun1/edit/(:any)', 'Akun1::update/$1');
$routes->delete('akun1/(:any)', 'Akun1::destroy/$1');

$routes->get('/akun2/new', 'Akun2::new');
$routes->get('/akun2/(:segment)/edit', 'Akun2::edit/$1');
$routes->post('/akun2/(:any)/edit', 'Akun2::delete/$1');
$routes->resource('akun2');

$routes->get('/akun3/new', 'Akun3::new');
$routes->post('/akun3/new', 'Akun3::create');
$routes->post('/akun3/(:segment)/edit', 'Akun3::edit/$1');
$routes->resource('akun3');


// $routes->get('/transaksi', 'Transaksi::index');
// $routes->post('/transaksi', 'Transaksi::create');
// $routes->resource('transaksi');
// $routes->get('transaksi/akun3', 'Transaksi::akun3');

$routes->get('transaksi/akun3', 'Transaksi::akun3');
$routes->get('transaksi/status', 'Transaksi::status');
$routes->get('/transaksi', 'Transaksi::index');
$routes->get('/transaksi/new', 'Transaksi::new');
$routes->post('/transaksi', 'Transaksi::create');
$routes->resource('transaksi');

$routes->resource('penyesuaian');

$routes->get('/jurnalumum', 'JurnalUmum::index');
$routes->get('/jurnalumum/pdf', 'JurnalUmum::pdf');

$routes->get('/posting', 'Posting::index');
$routes->get('/posting/pdf', 'Posting::pdf');

$routes->get('/neracasaldo', 'NeracaSaldo::index');
$routes->get('/neracasaldo/pdf', 'NeracaSaldo::pdf');

$routes->get('/neracalajur', 'NeracaLajur::index');
$routes->get('/neracalajur/pdf', 'NeracaLajur::pdf');

$routes->get('/labarugi', 'LabaRugi::index');
$routes->get('/labarugi/pdf', 'LabaRugi::pdf');

$routes->get('/perubahanmodal', 'PerubahanModal::index');
$routes->get('/perubahanmodal/pdf', 'PerubahanModal::pdf');

$routes->get('/neraca', 'Neraca::index');
$routes->get('/neraca/pdf', 'Neraca::pdf');

$routes->get('/aruskas', 'ArusKas::index');
$routes->get('/aruskas/pdf', 'ArusKas::pdf');
