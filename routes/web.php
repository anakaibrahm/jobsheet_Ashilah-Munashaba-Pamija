<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;

Route::controller(GuestController::class)->group(function () {

    // Beranda
    Route::get('/', 'beranda')->name('guest.beranda');

    // Katalog HP
    Route::get('/katalog', 'katalog')->name('guest.katalog');

    // Tentang
    Route::get('/tentang', 'tentang')->name('guest.tentang');

});
