<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ExportController;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('/category', CategoryController::class)->except(['create', 'edit', 'show']);
    Route::resource('/supplier', SupplierController::class)->except(['create', 'edit', 'show']);
    Route::resource('/product', ProductController::class)->except(['create', 'edit']);
    Route::resource('/stockTransaction', StockTransactionController::class)->only(['index', 'store']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Activity Log
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activityLog.index');

    // Exports
    Route::get('/export/products/excel',      [ExportController::class, 'productsExcel'])->name('export.products.excel');
    Route::get('/export/products/pdf',        [ExportController::class, 'productsPdf'])->name('export.products.pdf');
    Route::get('/export/transactions/excel',  [ExportController::class, 'transactionsExcel'])->name('export.transactions.excel');
    Route::get('/export/transactions/pdf',    [ExportController::class, 'transactionsPdf'])->name('export.transactions.pdf');
});

require __DIR__ . '/auth.php';
