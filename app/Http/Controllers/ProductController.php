<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {

        $products = Product::with('category')->orderBy('id', 'asc')->paginate(10);
        $categories = Category::all();
        return view('product.index', compact(['products', 'categories']));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_product' => 'required|string|max:255',
            'sku' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'category_id' => 'required|numeric',
        ]);

        Product::create($request->all());
        return to_route('product.index')->with('success', 'Data product berhasil di tambahkan');
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'nama_product' => 'required|string|max:255',
            'sku' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'quantity' => 'required|numeric',
            'category_id' => 'required|numeric',
        ]);
        $product->update($request->all());
        return to_route('product.index', compact('product'))->with('update', 'Data product berhasil diubah');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return to_route('product.index')->with('delete', 'Data product berhasil dihapus');
    }
}
