<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $totalCategories = Category::count();
        $totalStockQuantity = Product::sum('quantity');


        $recentTransactions = StockTransaction::with(['product', 'supplier'])->latest()->take(5)->get();

        $lowStockThreshold = 10;
        $lowStockProducts = Product::where('quantity', '<=', $lowStockThreshold)->orderBy('quantity', 'asc')->take(5)->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalSuppliers',
            'totalCategories',
            'totalStockQuantity',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}
