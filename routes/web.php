<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/akademi', function () {
    return view('akademi');
})->name('akademi');

Route::get('/dashboard-member', function () {
    return view('dashboard_member');
})->name('dashboard.member');

Route::get('/dashboard-admin', function () {
    return view('dashboard_admin');
})->name('dashboard.admin');

Route::get('/detail-kelas', function () {
    return view('detail_kelas');
})->name('detail.kelas');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

Route::get('/pembayaran-berhasil', function () {
    return view('pop_bayar_berhasil');
})->name('pembayaran.berhasil');

Route::get('/pembayaran-gagal', function () {
    return view('pop_bayar_gagal');
})->name('pembayaran.gagal');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/lupa-password', function () {
    return view('lupa_password');
})->name('lupa.password');

Route::get('/komunitas', function () {
    return view('komunitas');
})->name('komunitas');
