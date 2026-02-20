<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Exports\StockTransactionExport;
use App\Models\Product;
use App\Models\StockTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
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
}
