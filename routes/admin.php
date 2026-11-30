<?php

use App\Modules\Admin\Controllers\AdminDropController;
use App\Modules\Admin\Controllers\AdminFinanceController;
use App\Modules\Admin\Controllers\AdminHeroSlideController;
use App\Modules\Admin\Controllers\AdminHomeLookController;
use App\Modules\Admin\Controllers\AdminOrderController;
use App\Modules\Admin\Controllers\AdminProductController;
use App\Modules\Admin\Controllers\AdminReturnController;
use App\Modules\Admin\Controllers\AdminReviewController;
use App\Modules\Admin\Controllers\AdminSeriesController;
use App\Modules\Admin\Controllers\AdminVoucherController;
use App\Modules\Admin\Controllers\AuthController;
use App\Modules\Admin\Controllers\CrmAffiliateController;
use App\Modules\Admin\Controllers\CrmCustomerController;
use App\Modules\Admin\Controllers\CrmDsrController;
use App\Modules\Admin\Controllers\CrmFlowController;
use App\Modules\Admin\Controllers\CrmLoyaltyController;
use App\Modules\Admin\Controllers\CrmSegmentController;
use App\Modules\Admin\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Authentication with rate limiting to prevent brute force
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

// Quick login is strictly limited to local environment when app.demo_login is enabled, and MUST be POST + CSRF
if (app()->environment('local') && config('app.demo_login', false)) {
    Route::post('/quick-login/{userId}', [AuthController::class, 'quickLogin'])->name('quick-login');
}

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Admin Portal
Route::middleware('auth')->group(function () {
    // Command Center / Daily Decision Dashboard (Owner only)
    Route::get('/', [DashboardController::class, 'index'])->middleware('role:store_admin,crm_marketer')->name('dashboard');
    Route::get('/finance', [AdminFinanceController::class, 'index'])->middleware('role:owner')->name('finance.index');
    Route::post('/actions/{id}/resolve', [DashboardController::class, 'resolveActionItem'])->middleware('role:owner')->name('actions.resolve');
    Route::post('/actions/{id}/dismiss', [DashboardController::class, 'dismissActionItem'])->middleware('role:owner')->name('actions.dismiss');

    // Store & E-commerce Operations (owner, store_admin)
    Route::prefix('store')->name('store.')->middleware('role:store_admin')->group(function () {
        // Products
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}', [AdminProductController::class, 'show'])->name('products.show');
        Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');

        Route::patch('/products/{id}/stock', [AdminProductController::class, 'updateStock'])->name('products.stock');

        // Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

        // Returns
        Route::get('/returns', [AdminReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/{id}', [AdminReturnController::class, 'show'])->name('returns.show');
        Route::post('/returns/{id}/status', [AdminReturnController::class, 'updateStatus'])->name('returns.update-status');

        // Vouchers
        Route::get('/vouchers', [AdminVoucherController::class, 'index'])->name('vouchers.index');
        Route::post('/vouchers', [AdminVoucherController::class, 'store'])->name('vouchers.store');
        Route::patch('/vouchers/{id}/toggle', [AdminVoucherController::class, 'toggle'])->name('vouchers.toggle');

        // Drops & Waitlists
        Route::get('/drops', [AdminDropController::class, 'index'])->name('drops.index');
        Route::post('/drops', [AdminDropController::class, 'store'])->name('drops.store');
        Route::patch('/drops/{id}/toggle', [AdminDropController::class, 'toggle'])->name('drops.toggle');
        Route::post('/drops/waitlists/{id}/notify', [AdminDropController::class, 'markNotified'])->name('drops.waitlists.notify');

        // Konten toko: Hero Slides, Try The Look (beranda) & Koleksi/banner
        Route::get('/slides', [AdminHeroSlideController::class, 'index'])->name('slides.index');
        Route::get('/slides/create', [AdminHeroSlideController::class, 'create'])->name('slides.create');
        Route::post('/slides', [AdminHeroSlideController::class, 'store'])->name('slides.store');
        Route::get('/slides/{id}/edit', [AdminHeroSlideController::class, 'edit'])->name('slides.edit');
        Route::put('/slides/{id}', [AdminHeroSlideController::class, 'update'])->name('slides.update');
        Route::patch('/slides/{id}/toggle', [AdminHeroSlideController::class, 'toggle'])->name('slides.toggle');
        Route::delete('/slides/{id}', [AdminHeroSlideController::class, 'destroy'])->name('slides.destroy');

        Route::get('/looks', [AdminHomeLookController::class, 'index'])->name('looks.index');
        Route::get('/looks/create', [AdminHomeLookController::class, 'create'])->name('looks.create');
        Route::post('/looks', [AdminHomeLookController::class, 'store'])->name('looks.store');
        Route::get('/looks/{id}/edit', [AdminHomeLookController::class, 'edit'])->name('looks.edit');
        Route::put('/looks/{id}', [AdminHomeLookController::class, 'update'])->name('looks.update');
        Route::patch('/looks/{id}/toggle', [AdminHomeLookController::class, 'toggle'])->name('looks.toggle');
        Route::delete('/looks/{id}', [AdminHomeLookController::class, 'destroy'])->name('looks.destroy');

        Route::get('/series', [AdminSeriesController::class, 'index'])->name('series.index');
        Route::post('/series', [AdminSeriesController::class, 'store'])->name('series.store');
        Route::get('/series/{id}/edit', [AdminSeriesController::class, 'edit'])->name('series.edit');
        Route::put('/series/{id}', [AdminSeriesController::class, 'update'])->name('series.update');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{id}/toggle', [AdminReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    });

    // CRM & Retention (owner, crm_marketer)
    Route::prefix('crm')->name('crm.')->middleware('role:crm_marketer')->group(function () {
        // Customer 360 & Identity Resolution
        Route::get('/customers', [CrmCustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{id}', [CrmCustomerController::class, 'show'])->name('customers.show');
        Route::post('/customers/recalculate', [CrmCustomerController::class, 'recalculateRfm'])->name('customers.recalculate');
        Route::post('/customers/{id}/merge', [CrmCustomerController::class, 'merge'])->name('customers.merge');

        // RFM Segments
        Route::get('/segments', [CrmSegmentController::class, 'index'])->name('segments');

        // Email Flows & Owner Approval Queue
        Route::get('/flows', [CrmFlowController::class, 'index'])->name('flows');
        Route::post('/flows/runs/{id}/approve', [CrmFlowController::class, 'approve'])->middleware('role:owner')->name('flows.approve');
        Route::post('/flows/runs/{id}/reject', [CrmFlowController::class, 'reject'])->middleware('role:owner')->name('flows.reject');

        // Loyalty Points (otomatis dari status pesanan — tanpa input manual)
        Route::get('/loyalty', [CrmLoyaltyController::class, 'index'])->name('loyalty');

        // Affiliates & Creator Attribution
        Route::get('/affiliates', [CrmAffiliateController::class, 'index'])->name('affiliates');
        Route::post('/affiliates', [CrmAffiliateController::class, 'store'])->name('affiliates.store');

        // Data Subject Rights (DSR / UU PDP)
        Route::get('/dsr', [CrmDsrController::class, 'index'])->name('dsr');
        Route::post('/dsr', [CrmDsrController::class, 'store'])->name('dsr.store');
        Route::post('/dsr/{id}/process', [CrmDsrController::class, 'process'])->name('dsr.process');
    });
});

