<?php

use Illuminate\Support\Facades\Route;

// Customer (Phase 2: halaman statis; controller menyusul saat backend terhubung)
Route::view('/', 'customer.home')->name('home');
Route::view('/menu', 'customer.menu')->name('menu.index');
Route::view('/menu/{id}', 'customer.menu-detail')->whereNumber('id')->name('menu.show');
Route::view('/rasamatch', 'customer.rasamatch')->name('rasamatch');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::view('/cart', 'customer.cart')->name('cart.index');
Route::view('/checkout', 'customer.checkout')->name('checkout.index');

Route::view('/order/success/{id}', 'customer.order-success')->whereNumber('id')->name('orders.success');
Route::view('/orders', 'customer.orders')->name('orders.index');
Route::view('/orders/{id}/tracking', 'customer.order-tracking')->whereNumber('id')->name('orders.tracking');
Route::view('/orders/{id}', 'customer.order-detail')->whereNumber('id')->name('orders.show');

Route::view('/profile', 'customer.profile')->name('profile');

// Dashboard internal. Saat backend: tambahkan ->middleware(['auth', 'role:admin']) pada group.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard', ['role' => 'admin'])->name('dashboard');
});
