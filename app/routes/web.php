<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// === CONTOH ROUTING UNTUK BELAJAR ===

// 1. Route yang return teks langsung
Route::get('/halo', function () {
    return 'Halo! Ini route pertamaku di Laravel!';
});

// 2. Route dengan parameter URL
Route::get('/halo/{nama}', function ($nama) {
    return "Halo, $nama! Selamat datang di Laravel.";
});

// 3. Route dengan parameter opsional (tanda ?)
Route::get('/sapa/{nama?}', function ($nama = 'Teman') {
    return "Halo, $nama! Selamat datang di Laravel.";
});

// 4. Route dengan multiple parameters
Route::get('/post/{tahun}/{bulan}', function ($tahun, $bulan) {
    return "Menampilkan post dari $bulan/$tahun";
});
