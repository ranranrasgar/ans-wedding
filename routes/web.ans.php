<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda.index');
});

Route::get('/inspirasi', function () {
    return view('inspirasi.index');
});

Route::get('/paket', function () {
    return view('paket.index');
});

Route::get('/paket/detail', function () {
    return view('paket.detail');
});

Route::get('/paket/custom', function () {
    return view('paket.custom');
});

Route::get('/paket/custom/dekorasi', function () {
    return view('paket.custom-dekorasi');
});

Route::get('/paket/custom/makeup', function () {
    return view('paket.custom-makeup');
});

Route::get('/paket/custom/dokumentasi', function () {
    return view('paket.custom-dokumentasi');
});

Route::get('/paket/custom/hiburan', function () {
    return view('paket.custom-hiburan');
});

Route::get('/paket/custom/review', function () {
    return view('paket.custom-review');
});

Route::get('/checkout', function () {
    return view('checkout.index');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
});

Route::get('/portofolio', function () {
    return view('portofolio.index');
});

Route::get('/portofolio/detail', function () {
    return view('portofolio.detail');
});

Route::get('/vendor', function () {
    return view('vendor.detail');
});

Route::get('/vendor/detail', function () {
    return view('vendor.detail');
});

Route::get('/checklist', function () {
    return view('checklist.index');
});

Route::get('/checkout/payment', function () {
    return view('checkout.payment');
});

Route::get('/checkout/success', function () {
    return view('checkout.success');
});
