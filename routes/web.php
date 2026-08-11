<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about-us', function () {
    return view('aboutus');
})->name('about');

Route::get('/aboutus', function () {
    return view('aboutus');
});

Route::get('/shop', function () {
    return view('shop');
})->name('shop');
