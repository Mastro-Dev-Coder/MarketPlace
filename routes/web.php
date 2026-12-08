<?php

use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Storefront\AccountController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\ShopController;
use Illuminate\Support\Facades\Route;

// ── Guest-only ────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',                                   [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login',                                  [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register',                                [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register',                               [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/forgot-password',                         [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password',                        [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}',                  [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password',                         [NewPasswordController::class, 'store'])->name('password.update');
});

// ── Auth required (any logged-in user) ──────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout',  [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Cart
    Route::post('/cart',                 [CartController::class, 'store'])->name('cart.store');
    Route::get('/cart',                  [CartController::class, 'index'])->name('cart.index');
    Route::put('/cart/{item}',           [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}',        [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::get('/checkout',              [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout',             [CheckoutController::class, 'store'])->name('checkout.store');

    // Account
    Route::get('/account',               [AccountController::class, 'index'])->name('account.dashboard');
    Route::get('/account/orders',        [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/addresses',     [AccountController::class, 'addresses'])->name('account.addresses');
    Route::post('/account/addresses',    [AccountController::class, 'storeAddress'])->name('account.addresses.store');
    Route::get('/account/profile',       [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile',       [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password',      [AccountController::class, 'updatePassword'])->name('account.password.update');
});

// ── Public pages ──────────────────────────────────────────────────────────────
Route::get('/',    HomeController::class)->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('products.show');

// ── Admin ────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard',     [DashboardController::class])->name('dashboard');
        Route::resource('products',  ProductController::class);
        Route::resource('orders',    OrderController::class);
        Route::resource('users',     UserController::class);
        Route::resource('coupons',   CouponController::class);
    });
