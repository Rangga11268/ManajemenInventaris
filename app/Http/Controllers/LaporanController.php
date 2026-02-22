<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom    = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo      = $request->date_to   ?? now()->format('Y-m-d');
        $categoryId  = $request->category;
        $type        = $request->type; // in / out / null (all)

        // --- Summary stats for selected period ---
        $query = StockTransaction::with(['product.category', 'user', 'supplier'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        if ($categoryId) {
            $query->whereHas('product', fn($q) => $q->where('category_id', $categoryId));
        }
        if ($type) {
            $query->where('type', $type);
        }

        $transactions = (clone $query)->orderByDesc('created_at')->paginate(20)->appends($request->all());

        $totalIn  = (clone $query)->where('type', 'in')->sum('quantity');
        $totalOut = (clone $query)->where('type', 'out')->sum('quantity');
        $totalTx  = (clone $query)->count();

        // --- Top products by movement (in period) ---
        $topProducts = StockTransaction::select(
            'product_id',
            DB::raw('SUM(CASE WHEN type="in" THEN quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN type="out" THEN quantity ELSE 0 END) as total_out'),
            DB::raw('SUM(quantity) as total_movement')
        )
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->with('product.category')
            ->groupBy('product_id')
            ->orderByDesc('total_movement')
            ->take(10)
            ->get();

        // --- Current stock value ---
        $totalStockValue = Product::sum(DB::raw('quantity * price'));
        $totalStockQty   = Product::sum('quantity');
        $lowStockCount   = Product::whereColumn('quantity', '<=', 'min_stock')->count();
        $emptyStockCount = Product::where('quantity', 0)->count();

        // --- Category breakdown in period ---
        $categoryBreakdown = StockTransaction::select(
            'products.category_id',
            DB::raw('SUM(CASE WHEN stock_transactions.type="in" THEN stock_transactions.quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN stock_transactions.type="out" THEN stock_transactions.quantity ELSE 0 END) as total_out')
        )
            ->join('products', 'products.id', '=', 'stock_transactions.product_id')
            ->whereBetween('stock_transactions.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->with('product')
            ->groupBy('products.category_id')
            ->get()
            ->map(function ($row) {
                $row->category = Category::find($row->category_id);
                return $row;
            });

        $categories = Category::orderBy('nama_category')->get();

        return view('laporan.index', compact(
            'transactions',
            'totalIn',
            'totalOut',
            'totalTx',
            'topProducts',
            'totalStockValue',
            'totalStockQty',
            'lowStockCount',
            'emptyStockCount',
            'categoryBreakdown',
            'categories',
            'dateFrom',
            'dateTo',
            'categoryId',
            'type',
        ));
    }
}
