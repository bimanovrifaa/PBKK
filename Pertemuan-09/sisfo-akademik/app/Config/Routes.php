<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->post('informasi', 'DashboardController::storeInfo');
    $routes->post('informasi/(:num)/delete', 'DashboardController::deleteInfo/$1');

    // Master Data
    $routes->get('jurusan', 'MasterController::jurusan');
    $routes->post('jurusan', 'MasterController::storeJurusan');
    $routes->post('jurusan/(:num)/delete', 'MasterController::deleteJurusan/$1');

    $routes->get('prodi', 'MasterController::prodi');
    $routes->post('prodi', 'MasterController::storeProdi');
    $routes->post('prodi/(:num)/delete', 'MasterController::deleteProdi/$1');

    $routes->get('matakuliah', 'MasterController::matakuliah');
    $routes->post('matakuliah', 'MasterController::storeMatakuliah');
    $routes->post('matakuliah/(:segment)/delete', 'MasterController::deleteMatakuliah/$1');

    $routes->get('mahasiswa', 'MasterController::mahasiswa');
    $routes->post('mahasiswa', 'MasterController::storeMahasiswa');
    $routes->post('mahasiswa/(:segment)/delete', 'MasterController::deleteMahasiswa/$1');

    $routes->get('dosen', 'MasterController::dosen');
    $routes->post('dosen', 'MasterController::storeDosen');
    $routes->post('dosen/(:segment)/delete', 'MasterController::deleteDosen/$1');

    $routes->get('tahun-akademik', 'MasterController::tahunAkademik');
    $routes->post('tahun-akademik', 'MasterController::storeTahunAkademik');
    $routes->post('tahun-akademik/(:num)/activate', 'MasterController::activateTahunAkademik/$1');

    // Transaksi Akademik: KRS, Input Nilai, KHS, Transkrip
    $routes->get('krs', 'AkademikController::krs');
    $routes->post('krs/add', 'AkademikController::addKrs');
    $routes->post('krs/(:num)/delete', 'AkademikController::deleteKrs/$1');

    $routes->get('nilai', 'AkademikController::nilai');
    $routes->post('nilai/save', 'AkademikController::saveNilai');

    $routes->get('khs', 'AkademikController::khs');
    $routes->get('transkrip', 'AkademikController::transkrip');
});
