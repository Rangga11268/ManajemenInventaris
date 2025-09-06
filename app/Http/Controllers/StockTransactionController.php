<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $stockTransactions = StockTransaction::with('product', 'supplier')->latest();
        
        if ($search) {
            $stockTransactions->whereHas('product', function ($query) use ($search) {
                $query->where('nama_product', 'like', '%' . $search . '%');
            })->orWhereHas('supplier', function ($query) use ($search) {
                $query->where('nama_supplier', 'like', '%' . $search . '%');
            });
        }
        
        $stockTransactions = $stockTransactions->paginate(10)->appends(['search' => $search]);
        $products = Product::all();
        $suppliers = Supplier::all();
        
        return view('stockTransaction.index', compact(['stockTransactions', 'products', 'suppliers', 'search']));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'type' => 'required|string|in:in,out',
            'quantity' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255'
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

            StockTransaction::create([
                'product_id' => $validated['product_id'],
                'user_id' => Auth::id(),
                'supplier_id' => $validated['supplier_id'],
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'],
            ]);
        });

        return to_route('stockTransaction.index')->with('success', 'Data berhasil disimpan');
    }
}
