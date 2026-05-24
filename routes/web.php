<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\DriverController;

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
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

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

Route::get('/logout', [LogoutController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Handphone
    Route::get('/handphone', [AdminController::class, 'handphoneIndex'])->name('handphone.index');

    Route::get('/handphone/create', [AdminController::class, 'handphoneCreate'])->name('handphone.create');

    Route::post('/handphone', [AdminController::class, 'handphoneStore'])->name('handphone.store');

    Route::get('/handphone/{id}/edit', [AdminController::class, 'handphoneEdit'])->name('handphone.edit');

    Route::put('/handphone/{id}', [AdminController::class, 'handphoneUpdate'])->name('handphone.update');

    Route::delete('/handphone/{id}', [AdminController::class, 'handphoneDestroy'])->name('handphone.destroy');

    // User
    Route::get('/user', [AdminController::class, 'userIndex'])->name('user.index');

    Route::get('/user/create', [AdminController::class, 'userCreate'])->name('user.create');

    Route::post('/user', [AdminController::class, 'userStore'])->name('user.store');

    Route::get('/user/{id}/edit', [AdminController::class, 'userEdit'])->name('user.edit');

    Route::put('/user/{id}', [AdminController::class, 'userUpdate'])->name('user.update');

    Route::delete('/user/{id}', [AdminController::class, 'userDestroy'])->name('user.destroy');

});

// Customer Routes
Route::controller(CustomerController::class)
->prefix('customer')
->name('customer.')
->group(function () {
    Route::get('/dashboard', 'dashboard')
    ->name('dashboard');
    
    Route::get('/katalog', 'katalog')
    ->name('katalog');

    Route::get('/order', 'order')
    ->name('order');

    Route::post('/order', 'storeOrder')
    ->name('order.store');
});

// Operator Routes
Route::prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/order', [OperatorController::class, 'orders'])
        ->name('order');

    Route::put('/order/{id}', [OperatorController::class, 'updateOrder'])
        ->name('order.update');

});

// Driver Routes

Route::prefix('driver')->name('driver.')->group(function () {

    Route::get('/dashboard', [DriverController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/order', [DriverController::class, 'orders'])
        ->name('order');

    Route::post('/order/{id}/complete', [DriverController::class, 'completeOrder'])
        ->name('order.complete');

});