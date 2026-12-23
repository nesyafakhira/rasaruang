<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\RasaMatchController;
use Illuminate\Support\Facades\Route;

// ===== Publik =====
Route::view('/', 'customer.home')->name('home');
Route::view('/menu', 'customer.menu')->name('menu.index');
Route::view('/menu/{id}', 'customer.menu-detail')->whereNumber('id')->name('menu.show');
Route::view('/rasamatch', 'customer.rasamatch')->name('rasamatch');
Route::post('/rasamatch/search', [RasaMatchController::class, 'search'])->middleware('throttle:30,1')->name('rasamatch.search');
Route::view('/cart', 'customer.cart')->name('cart.index'); // keranjang di browser; login baru diwajibkan saat checkout

// ===== Auth =====
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
