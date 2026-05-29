<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/* ─── Public ─────────────────────────────────────────────────── */
Route::get('/', [HomeController::class, 'index'])->name('home');

/* ─── Image Serving ──────────────────────────────────────────── */
Route::get('/storage/{path}', [HomeController::class, 'serveImage'])->where('path', '.*')->name('image.serve');

/* ─── Auth ───────────────────────────────────────────────────── */
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login',   [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register',[AuthController::class, 'register'])->middleware('guest');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/* ─── Admin ──────────────────────────────────────────────────── */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/',                                         [AdminController::class, 'dashboard'])->name('dashboard');

    // Products
    Route::post('/products',                               [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}',                      [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}',                   [AdminController::class, 'destroyProduct'])->name('products.destroy');

    // Customers
    Route::get('/customers',                               [AdminController::class, 'customers'])->name('customers');
    Route::post('/customers/{user}/reset-password',        [AdminController::class, 'resetPassword'])->name('customers.reset-password');
    Route::delete('/customers/{user}',                     [AdminController::class, 'destroyCustomer'])->name('customers.destroy');

    // Transactions
    Route::get('/transactions',                            [AdminController::class, 'transactions'])->name('transactions');
    Route::get('/transactions/{transaction}',              [AdminController::class, 'showTransaction'])->name('transactions.show');
    Route::put('/transactions/{transaction}/status',       [AdminController::class, 'updateTransactionStatus'])->name('transactions.status');
    Route::delete('/transactions/{transaction}',           [AdminController::class, 'destroyTransaction'])->name('transactions.destroy');
    Route::get('/transactions/{transaction}/invoice',      [AdminController::class, 'printInvoice'])->name('transactions.invoice');
});

/* ─── Customer ───────────────────────────────────────────────── */
Route::prefix('toko')->name('customer.')->middleware('auth')->group(function () {
    Route::get('/',                                        [CustomerController::class, 'index'])->name('index')->withoutMiddleware('auth');
    Route::get('/produk/{product:slug}',                   [CustomerController::class, 'show'])->name('show')->withoutMiddleware('auth');

    // Cart
    Route::get('/keranjang',                               [CustomerController::class, 'cart'])->name('cart');
    Route::post('/keranjang/{product}',                    [CustomerController::class, 'addToCart'])->name('cart.add');
    Route::put('/keranjang/{cart}',                        [CustomerController::class, 'updateCart'])->name('cart.update');
    Route::delete('/keranjang/{cart}',                     [CustomerController::class, 'removeFromCart'])->name('cart.remove');

    // Checkout
    Route::get('/checkout',                                [CustomerController::class, 'checkout'])->name('checkout');
    Route::post('/checkout',                               [CustomerController::class, 'processCheckout'])->name('checkout.process');

    // Invoice
    Route::get('/invoice/{transaction}',                   [CustomerController::class, 'invoice'])->name('invoice');

    // Profile
    Route::get('/profil',                                  [CustomerController::class, 'profile'])->name('profile');
    Route::post('/profil',                                 [CustomerController::class, 'updateProfile'])->name('profile.update');
});

// Allow browsing without auth
Route::get('/toko', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/toko/produk/{product:slug}', [CustomerController::class, 'show'])->name('customer.show');
