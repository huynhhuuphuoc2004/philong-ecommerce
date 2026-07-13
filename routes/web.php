<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\BuildPcController;

// Frontend Routes
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/san-pham', [ShopController::class, 'products'])->name('products');
Route::get('/san-pham/{slug}', [ShopController::class, 'show'])->name('product.show');

// Build PC
Route::get('/build-pc', [BuildPcController::class, 'index'])->name('build-pc');
Route::get('/api/build-pc/products', [BuildPcController::class, 'getProducts']);

// Cart Routes
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/them', [CartController::class, 'add'])->name('cart.add');
Route::patch('/gio-hang/cap-nhat/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/gio-hang/xoa/{key}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout Routes (yêu cầu đăng nhập hoặc không tùy ý, ở đây tôi để ai cũng có thể vào Checkout, hoặc bắt buộc login)
// Giả định: Bắt buộc đăng nhập để mua hàng
Route::middleware('auth')->group(function () {
    Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/thanh-toan/thanh-cong/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Socialite Routes
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

// Profile Routes (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('attributes', AttributeController::class);
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);
});

require __DIR__.'/auth.php';
