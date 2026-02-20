<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $categories = Category::orderBy('id', 'asc');

        if ($search) {
            $categories->where('nama_category', 'like', '%' . $search . '%');
        }

        $categories = $categories->paginate(10)->appends(['search' => $search]);

        return view('category.index', compact(['categories', 'search']));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_category' => 'required|string|max:255|unique:categories,nama_category',
            'description'   => 'nullable|string|max:1000',
        ]);

        $category = Category::create($validated);

        ActivityLog::log('create', $category, "Menambahkan kategori: {$category->nama_category}");

        return to_route('category.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $old = $category->toArray();

        $validated = $request->validate([
            'nama_category' => 'required|string|max:255|unique:categories,nama_category,' . $category->id,
            'description'   => 'nullable|string|max:1000',
        ]);

        $category->update($validated);

        ActivityLog::log('update', $category, "Mengubah kategori: {$category->nama_category}", [
            'before' => $old,
            'after'  => $category->fresh()->toArray(),
        ]);

        return to_route('category.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        ActivityLog::log('delete', $category, "Menghapus kategori: {$category->nama_category}");

        $category->delete();
        return to_route('category.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
