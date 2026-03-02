<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\LowStockNotification;

class StockOpnameController extends Controller
{
    public function trashed(Request $request)
    {
        $opnames = StockOpname::onlyTrashed()->with('user')
            ->orderByDesc('deleted_at')
            ->paginate(15);
        return view('stockOpname.trashed', compact('opnames'));
    }

    public function restore($id)
    {
        $opname = StockOpname::onlyTrashed()->findOrFail($id);
        $opname->restore();
        ActivityLog::log('restore', $opname, "Stock opname #{$opname->id} direstore");
        return to_route('stockOpname.index')->with('success', 'Stock opname berhasil direstore.');
    }
    public function index(Request $request)
    {
        $opnames = StockOpname::with('user')
            ->withCount(['items', 'items as items_with_diff_count' => fn($q) => $q->where('selisih', '!=', 0)])
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('stockOpname.index', compact('opnames'));
    }

    public function create()
    {
        $products = Product::with('category')
            ->orderBy('nama_product')
            ->get();

        return view('stockOpname.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'       => 'required|date',
            'catatan'       => 'nullable|string|max:1000',
            'qty_actual'    => 'required|array',
            'qty_actual.*'  => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $opname = StockOpname::create([
                'user_id' => Auth::id(),
                'tanggal' => $request->tanggal,
                'catatan' => $request->catatan,
                'status'  => 'draft',
            ]);

            $products = Product::whereIn('id', array_keys($request->qty_actual))->get()->keyBy('id');

            foreach ($request->qty_actual as $productId => $qtyActual) {
                $product   = $products[$productId] ?? null;
                if (! $product) continue;

                $qtySystem = $product->quantity;
                $selisih   = (int) $qtyActual - $qtySystem;

                StockOpnameItem::create([
                    'stock_opname_id' => $opname->id,
                    'product_id'      => $productId,
                    'qty_system'      => $qtySystem,
                    'qty_actual'      => (int) $qtyActual,
                    'selisih'         => $selisih,
                ]);
            }

            ActivityLog::log('create', $opname, "Stock opname dibuat: tanggal {$opname->tanggal->format('d/m/Y')}");
        });

        return to_route('stockOpname.index')->with('success', 'Stock opname berhasil disimpan sebagai draft.');
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load(['user', 'items.product.category']);
        return view('stockOpname.show', compact('stockOpname'));
    }

    public function finalize(StockOpname $stockOpname)
    {
        if ($stockOpname->isFinalized()) {
            return back()->with('error', 'Opname ini sudah difinalisasi.');
        }

        DB::transaction(function () use ($stockOpname) {
            $stockOpname->load('items.product');

            foreach ($stockOpname->items as $item) {
                if ($item->selisih === 0) continue;

                $type = $item->selisih > 0 ? 'in' : 'out';
                $qty  = abs($item->selisih);

                // Create adjustment stock transaction
                StockTransaction::create([
                    'product_id'  => $item->product_id,
                    'user_id'     => Auth::id(),
                    'supplier_id' => null,
                    'type'        => $type,
                    'quantity'    => $qty,
                    'notes'       => "Penyesuaian dari stock opname #{$stockOpname->id} (tanggal {$stockOpname->tanggal->format('d/m/Y')})",
                ]);

                // Update product stock explicitly
                if ($item->selisih > 0) {
                    $item->product->increment('quantity', $item->selisih);
                } else {
                    $item->product->decrement('quantity', abs($item->selisih));
                }

                // Refresh to get updated quantity
                $item->product->refresh();

                // Check for low stock if it was a deficit
                if ($type === 'out' && $item->product->quantity <= $item->product->min_stock) {
                    $admins = User::role('admin')->get();
                    foreach ($admins as $admin) {
                        Mail::to($admin->email)->send(new LowStockNotification($item->product));
                    }
                }
            }

            $stockOpname->update([
                'status'       => 'finalized',
                'finalized_at' => now(),
            ]);

            ActivityLog::log('update', $stockOpname, "Stock opname #{$stockOpname->id} difinalisasi");
        });

        return to_route('stockOpname.show', $stockOpname)->with('success', 'Stock opname berhasil difinalisasi. Stok produk telah disesuaikan.');
    }

    public function destroy(StockOpname $stockOpname)
    {
        if ($stockOpname->isFinalized()) {
            return back()->with('error', 'Opname yang sudah difinalisasi tidak dapat dihapus.');
        }

        $stockOpname->delete();
        ActivityLog::log('delete', $stockOpname, "Stock opname #{$stockOpname->id} dihapus");

        return to_route('stockOpname.index')->with('success', 'Stock opname berhasil dihapus.');
    }
}
