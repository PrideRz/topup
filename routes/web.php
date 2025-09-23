<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\Admin\NominalController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('welcome');
});

// Admin dashboard
Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/topup', [TopupController::class, 'index'])->name('topup.index');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
Route::get('/topup/{id}', [TopupController::class, 'show'])->name('topup.show');

// Admin routes
Route::prefix('admin')->group(function () {
    // Nominal CRUD
    Route::get('nominals', [NominalController::class, 'index'])->name('admin.nominals.index');
    Route::get('nominals/create', [NominalController::class, 'create'])->name('admin.nominals.create');
    Route::post('nominals', [NominalController::class, 'store'])->name('admin.nominals.store');
    Route::get('nominals/{id}/edit', [NominalController::class, 'edit'])->name('admin.nominals.edit');
    Route::put('nominals/{id}', [NominalController::class, 'update'])->name('admin.nominals.update');
    Route::delete('nominals/{id}', [NominalController::class, 'destroy'])->name('admin.nominals.destroy');

    // PaymentMethod CRUD
    Route::get('payment_methods', [PaymentMethodController::class, 'index'])->name('admin.payment_methods.index');
    Route::get('payment_methods/create', [PaymentMethodController::class, 'create'])->name('admin.payment_methods.create');
    Route::post('payment_methods', [PaymentMethodController::class, 'store'])->name('admin.payment_methods.store');
    Route::get('payment_methods/{id}/edit', [PaymentMethodController::class, 'edit'])->name('admin.payment_methods.edit');
    Route::put('payment_methods/{id}', [PaymentMethodController::class, 'update'])->name('admin.payment_methods.update');
    Route::delete('payment_methods/{id}', [PaymentMethodController::class, 'destroy'])->name('admin.payment_methods.destroy');
    Route::post('payment_methods/{id}/toggle', [PaymentMethodController::class, 'toggleStatus'])->name('admin.payment_methods.toggle');
});

Route::post('/transaction/create', [TransactionController::class, 'store'])->name('transaction.store');