<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $totalCategories = Category::count();
        $totalStockQuantity = Product::sum('quantity');

        $recentTransactions = StockTransaction::with(['product', 'supplier', 'user'])->latest()->take(5)->get();

        // Low stock: use per-product min_stock threshold
        $lowStockProducts = Product::whereColumn('quantity', '<=', 'min_stock')
            ->orderBy('quantity', 'asc')
            ->take(10)
            ->get();

        $lowStockCount = Product::whereColumn('quantity', '<=', 'min_stock')->count();

        // Chart: stock in/out per day (last 7 days)
        $chartDays = collect();
        for ($i = 6; $i >= 0; $i--) {
            $chartDays->push(now()->subDays($i)->format('Y-m-d'));
        }

        $stockInData = StockTransaction::where('type', 'in')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(quantity) as total'))
            ->groupBy('date')
            ->pluck('total', 'date');

        $stockOutData = StockTransaction::where('type', 'out')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(quantity) as total'))
            ->groupBy('date')
            ->pluck('total', 'date');

        $chartLabels = $chartDays->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))->values();
        $chartStockIn = $chartDays->map(fn($d) => (int) ($stockInData[$d] ?? 0))->values();
        $chartStockOut = $chartDays->map(fn($d) => (int) ($stockOutData[$d] ?? 0))->values();

        // Category distribution
        $categoryData = Category::withCount('products')->orderByDesc('products_count')->get();
        $categoryLabels = $categoryData->pluck('nama_category');
        $categoryCounts = $categoryData->pluck('products_count');

        // Recent activity log
        $recentActivities = ActivityLog::with('user')->latest('created_at')->take(5)->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalSuppliers',
            'totalCategories',
            'totalStockQuantity',
            'recentTransactions',
            'lowStockProducts',
            'lowStockCount',
            'chartLabels',
            'chartStockIn',
            'chartStockOut',
            'categoryLabels',
            'categoryCounts',
            'recentActivities',
        ));
    }
}
