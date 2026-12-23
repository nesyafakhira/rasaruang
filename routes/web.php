<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer;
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

// ===== Customer =====
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::view('/checkout', 'customer.checkout')->name('checkout.index');
    Route::post('/checkout', [Customer\CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

    Route::get('/order/success/{id}', [Customer\OrderController::class, 'success'])->whereNumber('id')->name('orders.success');
    Route::get('/orders', [Customer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}/tracking', [Customer\OrderController::class, 'tracking'])->whereNumber('id')->name('orders.tracking');
    Route::get('/orders/{id}', [Customer\OrderController::class, 'show'])->whereNumber('id')->name('orders.show');
    Route::post('/orders/{id}/cancel', [Customer\OrderController::class, 'cancel'])->whereNumber('id')->name('orders.cancel');

    Route::get('/profile', [Customer\ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [Customer\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [Customer\ProfileController::class, 'password'])->middleware('throttle:6,1')->name('profile.password');
});
