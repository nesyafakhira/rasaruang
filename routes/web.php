<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Cashier;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Kitchen\KitchenController;
use App\Http\Controllers\Manager;
use App\Http\Controllers\RasaMatchController;
use App\Http\Controllers\Staff;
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

// ===== Kasir =====
Route::prefix('cashier')->name('cashier.')->middleware(['auth', 'role:cashier'])->group(function () {
    Route::get('/', [Cashier\CashierController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [Cashier\CashierController::class, 'incoming'])->name('orders');
    Route::get('/orders/{id}', [Cashier\CashierController::class, 'show'])->whereNumber('id')->name('orders.show');
    Route::get('/ready-orders', [Cashier\CashierController::class, 'ready'])->name('ready');
    Route::get('/payments', [Cashier\CashierController::class, 'payments'])->name('payments');
    Route::get('/transactions', [Cashier\CashierController::class, 'transactions'])->name('transactions');

    Route::post('/orders/{id}/confirm', [Cashier\OrderActionController::class, 'confirm'])->whereNumber('id')->name('orders.confirm');
    Route::post('/orders/{id}/cancel', [Cashier\OrderActionController::class, 'cancel'])->whereNumber('id')->name('orders.cancel');
    Route::post('/orders/{id}/pay', [Cashier\OrderActionController::class, 'pay'])->whereNumber('id')->name('orders.pay');
    Route::post('/orders/{id}/complete', [Cashier\OrderActionController::class, 'complete'])->whereNumber('id')->name('orders.complete');
});

// ===== Kitchen =====
Route::prefix('kitchen')->name('kitchen.')->middleware(['auth', 'role:kitchen_staff'])->group(function () {
    Route::get('/', [KitchenController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [KitchenController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [KitchenController::class, 'show'])->whereNumber('id')->name('orders.show');
    Route::get('/history', [KitchenController::class, 'history'])->name('history');
    Route::post('/orders/{id}/start', [KitchenController::class, 'start'])->whereNumber('id')->name('orders.start');
    Route::post('/orders/{id}/finish', [KitchenController::class, 'finish'])->whereNumber('id')->name('orders.finish');
});

// ===== Area bersama Admin & Manager (kategori, monitoring pesanan, laporan) =====
foreach (['admin' => 'administrator', 'manager' => 'manager'] as $area => $role) {
    Route::prefix($area)->name("{$area}.")->middleware(['auth', "role:{$role}"])->group(function () use ($area) {
        Route::get('/categories', [Staff\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [Staff\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [Staff\CategoryController::class, 'update'])->whereNumber('category')->name('categories.update');
        Route::delete('/categories/{category}', [Staff\CategoryController::class, 'destroy'])->whereNumber('category')->name('categories.destroy');

        Route::get('/orders', [Staff\OrderMonitorController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [Staff\OrderMonitorController::class, 'show'])->whereNumber('id')->name('orders.show');
        Route::get('/reports', Staff\ReportController::class)->name('reports');

        if ($area === 'manager') {
            Route::post('/orders/{id}/cancel', [Staff\OrderMonitorController::class, 'cancel'])->whereNumber('id')->name('orders.cancel');
        }
    });
}

// ===== Manager =====
Route::prefix('manager')->name('manager.')->middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/', Manager\DashboardController::class)->name('dashboard');
    Route::resource('menus', Manager\MenuController::class)->except('show')->whereNumber('menu');
    Route::resource('tables', Manager\TableController::class)->only(['index', 'store', 'update', 'destroy'])->whereNumber('table');
});

// ===== Admin =====
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('users', Admin\UserController::class)->except('show')->whereNumber('user');
});
