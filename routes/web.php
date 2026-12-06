<?php

use Illuminate\Support\Facades\Route;

// 1. Halaman Awal (Landing page bawaan Laravel)
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Utama Unilever (mengarah ke index.blade.php)
Route::get('/halaman-utama', function () {
    return view('index');
})->name('halaman.utama');

// 3. Halaman Discover Our Impact (mengarah ke impact.blade.php)
Route::get('/impact', function () {
    return view('impact');
})->name('impact');

// 4. Halaman Deskripsi Full (mengarah ke deskripsi_full.blade.php)
Route::get('/deskripsi-full', function () {
    return view('deskripsi_full');
})->name('deskripsi.full');

// 5. Halaman Deskripsi Singkat (tujuan tombol Contact Info)
Route::get('/deskripsi-singkat', function () {
    return view('deskripsi_singkat');
})->name('deskripsi.singkat');

// 6. Halaman How To / Reservation (mengarah ke howto.blade.php)
Route::get('/howto', function () {
    return view('howto');
})->name('howto');

// 7. Halaman Order (mengarah ke order.blade.php)
Route::get('/order', function () {
    return view('order');
})->name('order');