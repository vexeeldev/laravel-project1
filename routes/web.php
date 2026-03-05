<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Halaman About
Route::get('/about', function () {
    return view('about');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/detail', function () {
    return view('layouts.detail');
});