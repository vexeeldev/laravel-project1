<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DoctorController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/fitur', [PageController::class, 'fitur'])->name('fitur');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/analysis', [PageController::class, 'showAnalysis'])->name('analysis');
    Route::get('/results', [PageController::class, 'showResults'])->name('results');

    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors');
    Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
    Route::put('/doctors/{id}', [DoctorController::class, 'update'])->name('doctors.update');
    Route::delete('/doctors/{id}', [DoctorController::class, 'destroy'])->name('doctors.destroy');
});