<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminWebController;
use App\Services\UploadStorage;

// Serve persistent uploaded images safely (even when stored outside git-deployed public_html)
Route::get('/uploads/{path}', function (string $path) {
    $fullPath = UploadStorage::resolveFile($path);
    if (!$fullPath) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->withoutMiddleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
]);

// Fallback login route for Laravel default auth middleware
Route::get('/login', [AdminWebController::class, 'loginForm'])->name('login');

// Redirect root to admin login / dashboard
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminWebController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminWebController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminWebController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/', [AdminWebController::class, 'dashboard'])->name('index');
        Route::get('/dashboard', [AdminWebController::class, 'dashboard'])->name('dashboard');

        // Banners Management
        Route::get('/banners', [AdminWebController::class, 'banners'])->name('banners');
        Route::post('/banners', [AdminWebController::class, 'storeBanner'])->name('banners.store');
        Route::get('/banners/{id}/edit', [AdminWebController::class, 'editBanner'])->name('banners.edit');
        Route::put('/banners/{id}', [AdminWebController::class, 'updateBanner'])->name('banners.update');
        Route::delete('/banners/{id}', [AdminWebController::class, 'deleteBanner'])->name('banners.destroy');

        // Section Banners (New Arrivals, Featured Pieces, Occasion, Trending Bestsellers)
        Route::get('/section-banners', [AdminWebController::class, 'sectionBanners'])->name('sectionBanners');
        Route::post('/section-banners/{id}', [AdminWebController::class, 'updateSectionBanner'])->name('sectionBanners.update');

        // Products CRUD & Feature Toggle
        Route::get('/products', [AdminWebController::class, 'products'])->name('products');
        Route::get('/products/create', [AdminWebController::class, 'createProduct'])->name('products.create');
        Route::get('/products/bulk-import', [AdminWebController::class, 'bulkImportForm'])->name('products.bulkImport');
        Route::get('/products/bulk-template', [AdminWebController::class, 'downloadBulkTemplate'])->name('products.bulkTemplate');
        Route::post('/products/bulk-import', [AdminWebController::class, 'processBulkImport'])->name('products.bulkImport.process');
        Route::post('/products', [AdminWebController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{id}/edit', [AdminWebController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{id}', [AdminWebController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{id}', [AdminWebController::class, 'deleteProduct'])->name('products.destroy');
        Route::delete('/products/{productId}/images/{imageId}', [AdminWebController::class, 'deleteProductImage'])->name('products.images.destroy');
        Route::post('/products/{id}/toggle-featured', [AdminWebController::class, 'toggleFeaturedProduct'])->name('products.toggleFeatured');

        // Dedicated Featured Products / Home Dashboard Showcase Section
        Route::get('/featured', [AdminWebController::class, 'featuredProducts'])->name('featured');

        // Categories Management
        Route::get('/categories', [AdminWebController::class, 'categories'])->name('categories');
        Route::post('/categories', [AdminWebController::class, 'storeCategory'])->name('categories.store');
        Route::get('/categories/{id}/edit', [AdminWebController::class, 'editCategory'])->name('categories.edit');
        Route::put('/categories/{id}', [AdminWebController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{id}', [AdminWebController::class, 'deleteCategory'])->name('categories.destroy');
        Route::get('/categories/{id}/subcategories-json', [AdminWebController::class, 'getSubCategoriesByCategory'])->name('categories.subcategoriesJson');

        // SubCategories Management
        Route::get('/subcategories', [AdminWebController::class, 'subCategories'])->name('subcategories');
        Route::post('/subcategories', [AdminWebController::class, 'storeSubCategory'])->name('subcategories.store');
        Route::get('/subcategories/{id}/edit', [AdminWebController::class, 'editSubCategory'])->name('subcategories.edit');
        Route::put('/subcategories/{id}', [AdminWebController::class, 'updateSubCategory'])->name('subcategories.update');
        Route::delete('/subcategories/{id}', [AdminWebController::class, 'deleteSubCategory'])->name('subcategories.destroy');

        // Brands Management
        Route::get('/brands', [AdminWebController::class, 'brands'])->name('brands');
        Route::post('/brands', [AdminWebController::class, 'storeBrand'])->name('brands.store');
        Route::get('/brands/{id}/edit', [AdminWebController::class, 'editBrand'])->name('brands.edit');
        Route::put('/brands/{id}', [AdminWebController::class, 'updateBrand'])->name('brands.update');
        Route::delete('/brands/{id}', [AdminWebController::class, 'deleteBrand'])->name('brands.destroy');

        // Orders Management
        Route::get('/orders', [AdminWebController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [AdminWebController::class, 'showOrder'])->name('orders.show');
        Route::get('/orders/{id}/invoice', [AdminWebController::class, 'printInvoice'])->name('orders.invoice');
        Route::post('/orders/{id}/status', [AdminWebController::class, 'updateOrderStatus'])->name('orders.updateStatus');

        // Customers
        Route::get('/customers', [AdminWebController::class, 'customers'])->name('customers');
        Route::post('/customers/{id}/toggle-block', [AdminWebController::class, 'toggleBlockCustomer'])->name('customers.toggleBlock');

        // Coupons
        Route::get('/coupons', [AdminWebController::class, 'coupons'])->name('coupons');
        Route::post('/coupons', [AdminWebController::class, 'storeCoupon'])->name('coupons.store');
        Route::delete('/coupons/{id}', [AdminWebController::class, 'deleteCoupon'])->name('coupons.destroy');

        // Reviews Moderation
        Route::get('/reviews', [AdminWebController::class, 'reviews'])->name('reviews');
        Route::post('/reviews/{id}/status', [AdminWebController::class, 'updateReviewStatus'])->name('reviews.updateStatus');

        // Settings (Company Details, Logo, Contact, Announcement)
        Route::get('/settings', [AdminWebController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminWebController::class, 'updateSettings'])->name('settings.update');

        // Database Migrations Runner (Admin-only)
        Route::get('/migrate', [AdminWebController::class, 'showMigrations'])->name('migrate');
        Route::post('/migrate', [AdminWebController::class, 'runMigrations'])->name('migrate.run');
    });
});
