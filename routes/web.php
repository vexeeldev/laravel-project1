<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Halaman About
Route::get('/about', function () {
    return view('about');
})->name('about');