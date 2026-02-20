<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $suppliers = Supplier::orderBy('id', 'asc');

        if ($search) {
            $suppliers->where(function ($q) use ($search) {
                $q->where('nama_supplier', 'like', '%' . $search . '%')
                    ->orWhere('contact_person', 'like', '%' . $search . '%');
            });
        }

        $suppliers = $suppliers->paginate(10)->appends(['search' => $search]);

        return view('supplier.index', compact('suppliers', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier'  => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone_number'   => 'required|string|max:50',
            'address'        => 'nullable|string|max:1000',
        ]);

        $supplier = Supplier::create($validated);

        ActivityLog::log('create', $supplier, "Menambahkan supplier: {$supplier->nama_supplier}");

        return to_route('supplier.index')->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $old = $supplier->toArray();

        $validated = $request->validate([
            'nama_supplier'  => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone_number'   => 'required|string|max:50',
            'address'        => 'nullable|string|max:1000',
        ]);

        $supplier->update($validated);

        ActivityLog::log('update', $supplier, "Mengubah supplier: {$supplier->nama_supplier}", [
            'before' => $old,
            'after'  => $supplier->fresh()->toArray(),
        ]);

        return to_route('supplier.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        ActivityLog::log('delete', $supplier, "Menghapus supplier: {$supplier->nama_supplier}");

        $supplier->delete();
        return to_route('supplier.index')->with('success', 'Data supplier berhasil dihapus.');
    }
}
