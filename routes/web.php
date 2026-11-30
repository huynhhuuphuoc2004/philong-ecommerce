<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\SocialiteController;

// Frontend Routes
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/san-pham', [ShopController::class, 'products'])->name('products');
Route::get('/san-pham/{slug}', [ShopController::class, 'show'])->name('product.show');
Route::get('/lien-he', [ShopController::class, 'contact'])->name('contact');
Route::view('/chinh-sach-thanh-toan', 'shop.payment-policy')->name('payment-policy');
Route::view('/chinh-sach-bao-hanh', 'shop.warranty-policy')->name('warranty-policy');
Route::view('/chinh-sach-doi-tra', 'shop.return-policy')->name('return-policy');
Route::view('/chinh-sach-van-chuyen', 'shop.shipping-policy')->name('shipping-policy');


// Cart Routes
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/them', [CartController::class, 'add'])->name('cart.add');
Route::patch('/gio-hang/cap-nhat/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/gio-hang/xoa/{key}', [CartController::class, 'remove'])->name('cart.remove');

// Route VNPay Callback (để ngoài middleware auth phòng ngừa xung đột session redirect từ cổng thanh toán)
Route::get('/thanh-toan/vnpay-callback', [CheckoutController::class, 'vnpayCallback'])->name('checkout.vnpay_callback');

// Checkout Routes
Route::middleware('auth')->group(function () {
    Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/thanh-toan/thanh-cong/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/thanh-toan/vnpay-retry/{order_number}', [CheckoutController::class, 'vnpayRetry'])->name('checkout.vnpay_retry');
});

// Socialite Routes
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

// Profile & User Order Routes (Breeze + Shop)
Route::middleware('auth')->group(function () {
    Route::post('/lien-he', [ShopController::class, 'storeContact'])->name('contact.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Đơn hàng của tôi
    Route::get('/don-hang/{order_number}', [ShopController::class, 'orderShow'])->name('order.show');
    Route::patch('/don-hang/{order_number}/cancel', [ShopController::class, 'orderCancel'])->name('order.cancel');
});

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/revenue', [DashboardController::class, 'revenue'])->name('revenue');
    Route::resource('categories', CategoryController::class);
    Route::resource('attributes', AttributeController::class);
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('users', UserController::class);
    Route::get('banners', [\App\Http\Controllers\Admin\BannerController::class, 'index'])->name('banners.index');
    Route::post('banners', [\App\Http\Controllers\Admin\BannerController::class, 'update'])->name('banners.update');
    Route::get('promotions', [\App\Http\Controllers\Admin\PromotionController::class, 'index'])->name('promotions.index');
    Route::put('promotions/{product}', [\App\Http\Controllers\Admin\PromotionController::class, 'update'])->name('promotions.update');
    Route::get('featured', [\App\Http\Controllers\Admin\FeaturedController::class, 'index'])->name('featured.index');
    Route::patch('featured/{product}/toggle', [\App\Http\Controllers\Admin\FeaturedController::class, 'toggle'])->name('featured.toggle');
    Route::resource('contacts', \App\Http\Controllers\Admin\ContactController::class)->only(['index', 'show', 'destroy']);
    Route::patch('contacts/{contact}/status', [\App\Http\Controllers\Admin\ContactController::class, 'updateStatus'])->name('contacts.updateStatus');

    // API Routes
    Route::get('api/categories/{category}/attributes', [AttributeController::class, 'getByCategory'])->name('api.categories.attributes');
});

require __DIR__.'/auth.php';
