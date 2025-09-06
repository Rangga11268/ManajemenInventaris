<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $suppliers = Supplier::orderBy('id', 'asc');
        
        if ($search) {
            $suppliers->where('nama_supplier', 'like', '%' . $search . '%')
                      ->orWhere('contact_person', 'like', '%' . $search . '%');
        }
        
        $suppliers = $suppliers->paginate(10)->appends(['search' => $search]);
        
        return view('supplier.index', compact('suppliers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        Supplier::create($request->all());
        return to_route('supplier.index')->with('success', 'Data supplier berhasil di tambahkan');
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $supplier->update($request->all());
        return to_route('supplier.index', compact('supplier'))->with('update', 'Data supplier berhasil diubah');
    }
    
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return to_route('supplier.index')->with('delete', 'Data supplier berhasil dihapus');
    }
}
