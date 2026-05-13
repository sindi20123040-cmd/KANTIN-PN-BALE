<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. HALAMAN UTAMA & AUTH ---
$routes->get('/', 'Auth::index');
$routes->get('auth', 'Auth::index');
$routes->post('auth/loginProcess', 'Auth::loginProcess');
$routes->get('logout', 'Auth::logout');

// --- 2. GRUP ROUTE ADMIN ---
$routes->group('admin', function($routes) {
    // Jalur utama: localhost:8080/admin
    $routes->get('/', 'Admin::index'); 
    
    // Jalur cadangan: localhost:8080/admin/dashboard
    $routes->get('dashboard', 'Admin::index'); 
    
    // Kelola User: localhost:8080/admin/users
    $routes->get('users', 'Admin::users');
    $routes->post('user_save', 'Admin::user_save');
    $routes->post('user_update', 'Admin::user_update');
    $routes->get('user_delete/(:num)', 'Admin::user_delete/$1');

    // Fitur Penjual & Laporan
    $routes->get('daftar_penjual', 'Admin::daftar_penjual');
    $routes->get('detail_penjual/(:num)', 'Admin::detail_penjual/$1');
    $routes->get('laporan', 'Admin::laporan');
});

// --- GRUP ROUTE PENJUAL ---
$routes->group('penjual', function($routes) {
    $routes->get('/', 'Penjual::index');
    $routes->get('dashboard', 'Penjual::index');
    $routes->get('kasir', 'Penjual::kasir');
    $routes->get('menu', 'Penjual::menu');
    $routes->get('pesanan', 'Penjual::pesanan');
    $routes->get('riwayat', 'Penjual::riwayat');
    
    // Proses Data Menu
    $routes->post('menu_simpan', 'Penjual::menu_simpan');
    $routes->post('menu_update', 'Penjual::menu_update');
    $routes->get('menu_delete/(:num)', 'Penjual::menu_delete/$1');
    
    // Profil (PASTIKAN NAMA FUNGSI SAMA DENGAN CONTROLLER)
    $routes->get('profil', 'Penjual::profil');
    $routes->post('update_profil', 'Penjual::update_profil'); // Pakai update_profil agar cocok dengan form action tadi

    // Fitur Lainnya
    $routes->get('get_ajax_pesanan', 'Penjual::get_ajax_pesanan');
    $routes->post('proses_kasir', 'Penjual::proses_kasir');
    $routes->get('update_status/(:num)/(:any)', 'Penjual::update_status/$1/$2');
    $routes->get('update_status_group/(:any)/(:any)', 'Penjual::update_status_group/$1/$2');
    $routes->get('kirim_wa/(:any)', 'Penjual::kirim_wa/$1');
    $routes->get('logout', 'Penjual::logout');
    $routes->get('penjual/kirim_notif_wa/(:num)', 'Penjual::kirim_notif_wa/$1');
});


// --- 4. JALUR UNTUK PEMBELI / PEGAWAI (Diletakkan di luar grup penjual) ---
$routes->get('katalog', 'Katalog::index');
$routes->get('katalog/menu/(:num)', 'Katalog::menu/$1');
$routes->get('katalog/keranjang', 'Katalog::keranjang');
$routes->get('katalog/hapus_keranjang/(:num)', 'Katalog::hapus_keranjang/$1'); // Pastikan ini ada
$routes->post('katalog/tambah_keranjang', 'Katalog::tambah_keranjang');
$routes->post('katalog/checkout', 'Katalog::checkout');
$routes->get('katalog/profil', 'Katalog::profil'); // Tambahan untuk profil nanti
$routes->get('penjual/kirim_notif_wa/(:num)', 'Penjual::kirim_notif_wa/$1');


// --- 4. LAINNYA ---
$routes->get('buat-admin', 'Regis::index');
