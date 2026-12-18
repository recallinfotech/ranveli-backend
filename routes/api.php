<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\ProductController;
use App\Http\Controllers\Api\v1\CategoryController;
use App\Http\Controllers\Api\v1\CartController;
use App\Http\Controllers\Api\v1\WishlistController;
use App\Http\Controllers\Api\v1\OrderController;
use App\Http\Controllers\Api\v1\ReviewController;
use App\Http\Controllers\Api\v1\AdminController;

/*
|--------------------------------------------------------------------------
| RANVELI API Routes - Version 1
| Base URL: https://api.ranveli.in/api/v1/
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // --- Authentication (Sanctum) ---
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/google', [AuthController::class, 'googleLogin']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/user', [AuthController::class, 'user']);
            Route::put('/profile', [AuthController::class, 'updateProfile']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    // --- Storefront Public APIs ---
    Route::get('/home', [ProductController::class, 'home']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{slug}', [ProductController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/subcategories', [CategoryController::class, 'subcategories']);
    Route::get('/brands', [CategoryController::class, 'brands']);
    Route::get('/collections', [ProductController::class, 'collections']);
    Route::get('/search/autocomplete', [ProductController::class, 'autocomplete']);
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::get('/coupons', [OrderController::class, 'activeCoupons']);
    Route::get('/blogs', [ProductController::class, 'blogs']);
    Route::get('/blogs/{slug}', [ProductController::class, 'blogDetail']);
    Route::get('/pages/{slug}', [ProductController::class, 'pageDetail']);
    Route::get('/settings', [ProductController::class, 'getPublicSettings']);

    // --- Cart & Checkout ---
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'getCart']);
        Route::post('/add', [CartController::class, 'addItem']);
        Route::put('/update', [CartController::class, 'updateItem']);
        Route::delete('/remove/{id}', [CartController::class, 'removeItem']);
        Route::post('/apply-coupon', [CartController::class, 'applyCoupon']);
        Route::post('/remove-coupon', [CartController::class, 'removeCoupon']);
        Route::post('/clear', [CartController::class, 'clearCart']);
    });

    // --- Wishlist ---
    Route::prefix('wishlist')->group(function () {
        Route::get('/', [WishlistController::class, 'index']);
        Route::post('/toggle', [WishlistController::class, 'toggle']);
    });

    // --- Orders & Tracking ---
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::get('/{id}', [OrderController::class, 'show']);
        Route::post('/{id}/track', [OrderController::class, 'track']);
        Route::post('/{id}/return', [OrderController::class, 'requestReturn']);
    });

    // --- Customer Reviews ---
    Route::post('/reviews', [ReviewController::class, 'store']);

    // --- Admin Panel API (Protected by admin middleware / Sanctum) ---
    Route::prefix('admin')->group(function () {
        Route::post('/login', [AdminController::class, 'login']);

        Route::middleware(['auth:sanctum'])->group(function () {
            Route::get('/dashboard', [AdminController::class, 'dashboard']);
            Route::get('/products', [AdminController::class, 'products']);
            Route::post('/products', [AdminController::class, 'createProduct']);
            Route::put('/products/{id}', [AdminController::class, 'updateProduct']);
            Route::delete('/products/{id}', [AdminController::class, 'deleteProduct']);

            Route::get('/orders', [AdminController::class, 'orders']);
            Route::put('/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);
            Route::put('/orders/{id}/tracking', [AdminController::class, 'updateOrderTracking']);
            Route::post('/orders/{id}/refund', [AdminController::class, 'refundOrder']);

            Route::get('/customers', [AdminController::class, 'customers']);
            Route::put('/customers/{id}/toggle-block', [AdminController::class, 'toggleBlockCustomer']);

            Route::get('/inventory', [AdminController::class, 'inventory']);
            Route::put('/inventory/update', [AdminController::class, 'updateInventory']);

            Route::get('/coupons', [AdminController::class, 'coupons']);
            Route::post('/coupons', [AdminController::class, 'createCoupon']);
            Route::delete('/coupons/{code}', [AdminController::class, 'deleteCoupon']);

            Route::get('/reviews', [AdminController::class, 'reviews']);
            Route::put('/reviews/{id}/status', [AdminController::class, 'moderateReview']);

            Route::get('/settings', [AdminController::class, 'getSettings']);
            Route::put('/settings', [AdminController::class, 'updateSettings']);
        });
    });
});
