<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockNotification;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $categoryFilter = $request->get('category');
        $minStock = $request->get('min_stock');
        $maxStock = $request->get('max_stock');
        $createdAt = $request->get('created_at');

        $products = Product::with('category')->orderBy('id', 'asc');

        if ($search) {
            $products->where(function ($q) use ($search) {
                $q->where('nama_product', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        if ($categoryFilter) {
            $products->where('category_id', $categoryFilter);
        }

        if ($minStock !== null && $minStock !== '') {
            $products->where('quantity', '>=', (int)$minStock);
        }
        if ($maxStock !== null && $maxStock !== '') {
            $products->where('quantity', '<=', (int)$maxStock);
        }
        if ($createdAt) {
            $products->whereDate('created_at', $createdAt);
        }

        $products = $products->paginate(10)->appends([
            'search' => $search,
            'category' => $categoryFilter,
            'min_stock' => $minStock,
            'max_stock' => $maxStock,
            'created_at' => $createdAt,
        ]);
        $categories = Category::all();

        return view('product.index', compact('products', 'categories', 'search', 'categoryFilter'));
    }

    public function show(string $id)
    {
        $product = Product::with(['category', 'stockTransactions' => function ($q) {
            $q->with('supplier', 'user')->latest()->take(20);
        }])->findOrFail($id);

        return view('product.show', compact('product'));
    }

    public function printBarcode(string $id)
    {
        $product = Product::findOrFail($id);
        return view('product.print-barcode', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_product' => 'required|string|max:255',
            'sku'          => 'required|string|max:255|unique:products,sku',
            'description'  => 'nullable|string|max:1000',
            'price'        => 'required|numeric|min:0',
            'quantity'     => 'required|integer|min:0',
            'unit'         => 'required|string|max:50',
            'category_id'  => 'required|exists:categories,id',
            'min_stock'    => 'nullable|integer|min:0',
            'photo'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $validated['min_stock'] = $validated['min_stock'] ?? 10;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('products', 'public');
        }

        $product = Product::create($validated);

        ActivityLog::log('create', $product, "Menambahkan produk: {$product->nama_product}");

        return to_route('product.index')->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $old = $product->toArray();

        $validated = $request->validate([
            'nama_product' => 'required|string|max:255',
            'sku'          => 'required|string|max:255|unique:products,sku,' . $product->id,
            'description'  => 'nullable|string|max:1000',
            'price'        => 'required|numeric|min:0',
            'quantity'     => 'required|integer|min:0',
            'unit'         => 'required|string|max:50',
            'category_id'  => 'required|exists:categories,id',
            'min_stock'    => 'nullable|integer|min:0',
            'photo'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }
            $validated['photo'] = $request->file('photo')->store('products', 'public');
        }

        $product->update($validated);

        ActivityLog::log('update', $product, "Mengubah produk: {$product->nama_product}", [
            'before' => $old,
            'after'  => $product->fresh()->toArray(),
        ]);

        // Check if quantity was manually updated to be below min_stock
        if ($product->quantity <= $product->min_stock && $old['quantity'] > $old['min_stock']) {
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new LowStockNotification($product));
            }
        }

        return to_route('product.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        ActivityLog::log('delete', $product, "Menghapus produk: {$product->nama_product}");

        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        $product->delete();
        return to_route('product.index')->with('success', 'Data produk berhasil dihapus.');
    }
}
