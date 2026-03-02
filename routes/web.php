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
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\LaporanController;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Profile (all authenticated)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard & views (all roles)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/category',         [CategoryController::class, 'index'])->name('category.index');
    Route::get('/supplier',         [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])->name('supplier.show');
    Route::get('/product',          [ProductController::class, 'index'])->name('product.index');
    Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
    Route::get('/product/{product}/print-barcode', [ProductController::class, 'printBarcode'])->name('product.print-barcode');
    Route::get('/stockTransaction', [StockTransactionController::class, 'index'])->name('stockTransaction.index');

    // Stock transaction create (admin & staff)
    Route::post('/stockTransaction', [StockTransactionController::class, 'store'])->name('stockTransaction.store');

    // Laporan (all roles)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Stock Opname – read (all roles), IMPORTANT: static /create before /{stockOpname}
    Route::get('/stock-opname',                       [StockOpnameController::class, 'index'])->name('stockOpname.index');
    Route::get('/stock-opname/create',                [StockOpnameController::class, 'create'])->name('stockOpname.create')->middleware('role:admin');
    Route::get('/stock-opname/{stockOpname}',         [StockOpnameController::class, 'show'])->name('stockOpname.show');

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        Route::post('/import/products', [ExportController::class, 'importProducts'])->name('import.products');
        // Stock Opname soft delete & restore
        Route::get('/stock-opname/trashed', [StockOpnameController::class, 'trashed'])->name('stockOpname.trashed');
        Route::post('/stock-opname/{id}/restore', [StockOpnameController::class, 'restore'])->name('stockOpname.restore');
        // Category CUD
        Route::post('/category',             [CategoryController::class, 'store'])->name('category.store');
        Route::put('/category/{category}',   [CategoryController::class, 'update'])->name('category.update');
        Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');

        // Supplier CUD
        Route::post('/supplier',             [SupplierController::class, 'store'])->name('supplier.store');
        Route::put('/supplier/{supplier}',   [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

        // Product CUD
        Route::post('/product',              [ProductController::class, 'store'])->name('product.store');
        Route::put('/product/{product}',     [ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/{product}',  [ProductController::class, 'destroy'])->name('product.destroy');

        // User management
        Route::get('/users',                          [UserController::class, 'index'])->name('user.index');
        Route::patch('/users/{user}/role',            [UserController::class, 'updateRole'])->name('user.updateRole');
        Route::delete('/users/{user}',                [UserController::class, 'destroy'])->name('user.destroy');

        // Stock Opname CUD (admin only)
        Route::post('/stock-opname',                           [StockOpnameController::class, 'store'])->name('stockOpname.store');
        Route::post('/stock-opname/{stockOpname}/finalize',    [StockOpnameController::class, 'finalize'])->name('stockOpname.finalize');
        Route::delete('/stock-opname/{stockOpname}',           [StockOpnameController::class, 'destroy'])->name('stockOpname.destroy');

        // Activity Log
        Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activityLog.index');

        // Exports
        Route::get('/export/products/excel',     [ExportController::class, 'productsExcel'])->name('export.products.excel');
        Route::get('/export/products/pdf',       [ExportController::class, 'productsPdf'])->name('export.products.pdf');
        Route::get('/export/transactions/excel', [ExportController::class, 'transactionsExcel'])->name('export.transactions.excel');
        Route::get('/export/transactions/pdf',   [ExportController::class, 'transactionsPdf'])->name('export.transactions.pdf');
        Route::get('/export/laporan/pdf',        [ExportController::class, 'laporanPdf'])->name('export.laporan.pdf');
    });
});

require __DIR__ . '/auth.php';
