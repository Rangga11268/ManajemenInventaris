<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Exports\StockTransactionExport;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function importProducts(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Exports\ProductImport, $request->file('file'));
        return back()->with('success', 'Import produk berhasil.');
    }
    // ── Products ─────────────────────────────────────────────────────────────

    public function productsExcel()
    {
        $filename = 'produk-' . now()->format('Ymd-His') . '.xlsx';
        return Excel::download(new ProductExport, $filename);
    }

    public function productsPdf()
    {
        $products = Product::with('category')->orderBy('id')->get();
        $pdf = Pdf::loadView('exports.products-pdf', compact('products'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('produk-' . now()->format('Ymd-His') . '.pdf');
    }

    // ── Stock Transactions ────────────────────────────────────────────────────

    public function transactionsExcel(Request $request)
    {
        $filters  = $request->only(['search', 'type', 'date_from', 'date_to']);
        $filename = 'transaksi-' . now()->format('Ymd-His') . '.xlsx';
        return Excel::download(new StockTransactionExport($filters), $filename);
    }

    public function transactionsPdf(Request $request)
    {
        $filters = $request->only(['search', 'type', 'date_from', 'date_to']);

        $query = StockTransaction::with(['product', 'supplier', 'user'])->latest();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('product', fn($q) => $q->where('nama_product', 'like', "%{$search}%"));
        }
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $transactions = $query->get();
        $pdf = Pdf::loadView('exports.transactions-pdf', compact('transactions', 'filters'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('transaksi-' . now()->format('Ymd-His') . '.pdf');
    }

    // ── Laporan ───────────────────────────────────────────────────────────────

    public function laporanPdf(Request $request)
    {
        $dateFrom   = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo     = $request->date_to   ?? now()->format('Y-m-d');
        $categoryId = $request->category;
        $type       = $request->type;

        $query = StockTransaction::with(['product.category', 'user', 'supplier'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        if ($categoryId) {
            $query->whereHas('product', fn($q) => $q->where('category_id', $categoryId));
        }
        if ($type) {
            $query->where('type', $type);
        }

        $transactions    = (clone $query)->orderByDesc('created_at')->get();
        $totalIn         = (clone $query)->where('type', 'in')->sum('quantity');
        $totalOut        = (clone $query)->where('type', 'out')->sum('quantity');
        $totalTx         = (clone $query)->count();
        $totalStockValue = Product::sum(DB::raw('quantity * price'));
        $lowStockCount   = Product::whereColumn('quantity', '<=', 'min_stock')->count();
        $emptyStockCount = Product::where('quantity', 0)->count();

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

        $categoryBreakdown = StockTransaction::select(
            'products.category_id',
            DB::raw('SUM(CASE WHEN stock_transactions.type="in" THEN stock_transactions.quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN stock_transactions.type="out" THEN stock_transactions.quantity ELSE 0 END) as total_out')
        )
            ->join('products', 'products.id', '=', 'stock_transactions.product_id')
            ->whereBetween('stock_transactions.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->groupBy('products.category_id')
            ->get()
            ->map(function ($row) {
                $row->category = Category::find($row->category_id);
                return $row;
            });

        $categoryName = $categoryId ? Category::find($categoryId)?->nama_category : null;
        $typeName     = $type === 'in' ? 'Masuk' : ($type === 'out' ? 'Keluar' : null);

        $pdf = Pdf::loadView('exports.laporan-pdf', compact(
            'transactions',
            'totalIn',
            'totalOut',
            'totalTx',
            'topProducts',
            'totalStockValue',
            'lowStockCount',
            'emptyStockCount',
            'categoryBreakdown',
            'dateFrom',
            'dateTo',
            'categoryName',
            'typeName'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-' . now()->format('Ymd-His') . '.pdf');
    }
}
