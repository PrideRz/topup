<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Admin dashboard
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/topup', [TopupController::class, 'index'])->name('topup.index');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
Route::post('/topup/order/{game}', [TopupController::class, 'order'])->name('topup.order');
Route::post('/topup/checkout/{game}/{nominal}', [TopupController::class, 'checkout'])->name('topup.checkout');
// Route::get('/topup/{id}', [TopupController::class, 'show'])->name('topup.show');

// Admin routes
Route::prefix('admin')->group(function () {
    // Nominal CRUD hanya lewat manajemen tiap game

    // PaymentMethod CRUD
    Route::get('payment_methods', [PaymentMethodController::class, 'index'])->name('admin.payment_methods.index');
    Route::get('payment_methods/create', [PaymentMethodController::class, 'create'])->name('admin.payment_methods.create');
    Route::post('payment_methods', [PaymentMethodController::class, 'store'])->name('admin.payment_methods.store');
    Route::get('payment_methods/{id}/edit', [PaymentMethodController::class, 'edit'])->name('admin.payment_methods.edit');
    Route::put('payment_methods/{id}', [PaymentMethodController::class, 'update'])->name('admin.payment_methods.update');
    Route::delete('payment_methods/{id}', [PaymentMethodController::class, 'destroy'])->name('admin.payment_methods.destroy');
    Route::post('payment_methods/{id}/toggle', [PaymentMethodController::class, 'toggleStatus'])->name('admin.payment_methods.toggle');

    // Banner Management
    Route::get('banners', [BannerController::class, 'index'])->name('admin.banners.index');
    Route::get('banners/create', [BannerController::class, 'create'])->name('admin.banners.create');
    Route::post('banners', [BannerController::class, 'store'])->name('admin.banners.store');
    Route::get('banners/{banner}/edit', [BannerController::class, 'edit'])->name('admin.banners.edit');
    Route::put('banners/{banner}', [BannerController::class, 'update'])->name('admin.banners.update');
    Route::post('banners/{banner}/toggle', [BannerController::class, 'toggleActive'])->name('admin.banners.toggle');
    Route::delete('banners/{banner}', [BannerController::class, 'destroy'])->name('admin.banners.destroy');

    // Game Management
    Route::resource('games', GameController::class)->names([
        'index' => 'admin.games.index',
        'create' => 'admin.games.create',
        'store' => 'admin.games.store',
        'edit' => 'admin.games.edit',
        'update' => 'admin.games.update',
        'destroy' => 'admin.games.destroy',
    ]);

    // Nominal CRUD per game
    Route::prefix('games/{game}')->group(function () {
        Route::get('nominals', [GameController::class, 'manageNominals'])->name('admin.games.nominals');
        Route::get('nominals/create', [GameController::class, 'addNominalForm'])->name('admin.nominals.create');
        Route::post('nominals', [GameController::class, 'storeNominal'])->name('admin.nominals.store');
        Route::get('nominals/{nominal}/edit', [GameController::class, 'editNominal'])->name('admin.nominals.edit');
        Route::put('nominals/{nominal}', [GameController::class, 'updateNominal'])->name('admin.nominals.update');
        Route::delete('nominals/{nominal}', [GameController::class, 'deleteNominal'])->name('admin.nominals.destroy');
    });
});

Route::post('/transaction/create', [TransactionController::class, 'store'])->name('transaction.store');