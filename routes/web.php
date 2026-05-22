<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

Route::controller(GuestController::class)->group(function () {

    // Beranda
    Route::get('/', 'beranda')->name('beranda');

    // Katalog HP
    Route::get('/katalog', 'katalog')->name('guest.katalog');

    // Tentang
    Route::get('/tentang', 'tentang')->name('guest.tentang');
});

// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Register Routes
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Dashboard Routes
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/operator/dashboard', function () {
    return view('operator.dashboard');
})->name('operator.dashboard');

Route::get('/customer/dashboard', function () {
    return view('customer.dashboard');
})->name('customer.dashboard');

Route::get('/driver/dashboard', function () {
    return view('driver.dashboard');
})->name('driver.dashboard');