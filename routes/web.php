<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/buku', function () {
    return view('buku.index');
});

Route::get('/anggota', function () {
    return view('anggota.index');
});

Route::get('/transaksi', function () {
    return view('transaksi.index');
});