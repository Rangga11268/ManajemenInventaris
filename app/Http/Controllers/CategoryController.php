<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $categories = Category::orderBy('id', 'asc');
        
        if ($search) {
            $categories->where('nama_category', 'like', '%' . $search . '%');
        }
        
        $categories = $categories->paginate(5)->appends(['search' => $search]);
        
        return view('category.index', compact(['categories', 'search']));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_category' => 'required|string|max:255|unique:categories,nama_category',
            'description' => 'required|string|max:255'
        ]);

        Category::create($request->only('nama_category', 'description'));
        return to_route('category.index')->with('success', 'Kategori berhasil ditambahkan.');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $request->validate([
            'nama_category' => 'required|string|max:255|unique:categories,nama_category,' . $category->id,
            'description' => 'required|string|max:255'
        ]);

        $category->update($request->only('nama_category', 'description'));
        return to_route('category.index', compact('category'))->with('update', 'Kategori berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('category.index')->with('delete', 'Kategori berhasil dihapus.');
    }
}
