<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;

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
});

require __DIR__ . '/auth.php';
