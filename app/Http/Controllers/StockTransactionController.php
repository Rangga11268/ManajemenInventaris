<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockNotification;

class StockTransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $typeFilter = $request->get('type');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $stockTransactions = StockTransaction::with('product', 'supplier', 'user')->latest();

        if ($search) {
            $stockTransactions->where(function ($q) use ($search) {
                $q->whereHas('product', function ($query) use ($search) {
                    $query->where('nama_product', 'like', '%' . $search . '%');
                })->orWhereHas('supplier', function ($query) use ($search) {
                    $query->where('nama_supplier', 'like', '%' . $search . '%');
                });
            });
        }

        if ($typeFilter && in_array($typeFilter, ['in', 'out'])) {
            $stockTransactions->where('type', $typeFilter);
        }

        if ($dateFrom) {
            $stockTransactions->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $stockTransactions->whereDate('created_at', '<=', $dateTo);
        }

        $stockTransactions = $stockTransactions->paginate(10)->appends([
            'search' => $search,
            'type' => $typeFilter,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ]);

        $products = Product::orderBy('nama_product')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('stockTransaction.index', compact('stockTransactions', 'products', 'suppliers', 'search', 'typeFilter', 'dateFrom', 'dateTo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'type'        => 'required|string|in:in,out',
            'quantity'    => 'required|integer|min:1',
            'notes'       => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'in') {
                $product->quantity += $quantity;
            } elseif ($validated['type'] === 'out') {
                if ($product->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok produk tidak mencukupi. Stok saat ini: ' . $product->quantity,
                    ]);
                }
                $product->quantity -= $quantity;
            }

            $product->save();

            $transaction = StockTransaction::create([
                'product_id'  => $validated['product_id'],
                'user_id'     => Auth::id(),
                'supplier_id' => $validated['supplier_id'] ?? null,
                'type'        => $validated['type'],
                'quantity'    => $validated['quantity'],
                'notes'       => $validated['notes'] ?? null,
            ]);

            $typeLabel = $validated['type'] === 'in' ? 'masuk' : 'keluar';
            ActivityLog::log('create', $transaction, "Transaksi stok {$typeLabel}: {$product->nama_product} ({$quantity} unit)");

            // Check for low stock after an 'out' transaction
            if ($validated['type'] === 'out' && $product->quantity <= $product->min_stock) {
                $admins = User::role('admin')->get();
                foreach ($admins as $admin) {
                    Mail::to($admin->email)->queue(new LowStockNotification($product));
                }
            }
        });

        return to_route('stockTransaction.index')->with('success', 'Transaksi stok berhasil disimpan.');
    }
}
