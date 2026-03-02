<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8" x-data="{
        showAddModal: false
    }">

        {{-- Alert --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Transaksi Stok</h1>
                <p class="text-sm text-gray-500 mt-1">Catat barang masuk & keluar</p>
            </div>
            <div class="flex items-center gap-2">
                {{-- Export Dropdown --}}
                <div class="relative" x-data="{ exportOpen: false }">
                    <button @click="exportOpen = !exportOpen" class="btn btn-outline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Export
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="exportOpen" @click.away="exportOpen = false" x-transition
                        class="absolute right-0 mt-2 w-44 bg-white border border-slate-200 rounded-xl shadow-lg py-2 z-50"
                        style="display:none">
                        <a href="{{ route('export.transactions.excel', request()->query()) }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Excel (.xlsx)
                        </a>
                        <a href="{{ route('export.transactions.pdf', request()->query()) }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            PDF (.pdf)
                        </a>
                    </div>
                </div>
                <button @click="showAddModal = true" class="btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Transaksi
                </button>
            </div>
        </div>

        {{-- Search --}}
        <div class="mb-4">
            <x-search-form action="{{ route('stockTransaction.index') }}" placeholder="Cari produk atau supplier..."
                :value="$search ?? ''" />
        </div>

        {{-- Filters --}}
        <form action="{{ route('stockTransaction.index') }}" method="GET" class="filter-bar">
            @if ($search)
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            <div class="form-group">
                <label class="form-label">Tipe</label>
                <select name="type" class="form-control form-select" style="min-width: 150px;">
                    <option value="">Semua Tipe</option>
                    <option value="in" {{ ($typeFilter ?? '') == 'in' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="out" {{ ($typeFilter ?? '') == 'out' ? 'selected' : '' }}>Barang Keluar</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom ?? '' }}"
                    style="min-width: 150px;">
            </div>
            <div class="form-group">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo ?? '' }}"
                    style="min-width: 150px;">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('stockTransaction.index') }}" class="btn btn-outline btn-sm">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-container">
            <div class="table-responsive overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px">No</th>
                            <th>Produk</th>
                            <th>Supplier</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Jumlah</th>
                            <th>Catatan</th>
                            <th>Dicatat Oleh</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockTransactions as $index => $transaction)
                            <tr>
                                <td>{{ $stockTransactions->firstItem() + $index }}</td>
                                <td class="font-medium text-gray-900">
                                    {{ $transaction->product->nama_product ?? 'N/A' }}
                                </td>
                                <td>{{ $transaction->supplier->nama_supplier ?? '-' }}</td>
                                <td class="text-center">
                                    @if ($transaction->type == 'in')
                                        <span class="badge badge-success">Barang Masuk</span>
                                    @else
                                        <span class="badge badge-danger">Barang Keluar</span>
                                    @endif
                                </td>
                                <td class="text-center font-medium">{{ $transaction->quantity }}</td>
                                <td>{{ Str::limit($transaction->notes, 30) ?? '-' }}</td>
                                <td class="text-sm text-gray-500">{{ $transaction->user->name ?? '-' }}</td>
                                <td class="text-sm text-gray-500 whitespace-nowrap">
                                    {{ $transaction->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-gray-400">
                                    Tidak ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($stockTransactions->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $stockTransactions->links() }}
                </div>
            @endif
        </div>

        {{-- Add Modal --}}
        <div x-show="showAddModal" x-cloak class="modal-overlay" x-transition.opacity>
            <div class="modal-content" @click.away="showAddModal = false" x-transition>
                <div class="modal-header">
                    <h3 class="modal-title">Tambah Transaksi Stok</h3>
                    <button @click="showAddModal = false" class="modal-close">&times;</button>
                </div>
                <form action="{{ route('stockTransaction.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Produk <span class="text-red-500">*</span></label>
                            <select name="product_id" class="form-control form-select" required>
                                <option value="">Pilih Produk</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->nama_product }} (Stok:
                                        {{ $product->quantity }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('product_id')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" class="form-control form-select">
                                <option value="">Pilih Supplier (opsional)</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('supplier_id')" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Tipe Transaksi <span class="text-red-500">*</span></label>
                                <select name="type" class="form-control form-select" required>
                                    <option value="">Pilih Tipe</option>
                                    <option value="in">Barang Masuk</option>
                                    <option value="out">Barang Keluar</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jumlah <span class="text-red-500">*</span></label>
                                <input type="number" name="quantity" class="form-control" placeholder="0"
                                    min="1" required>
                                <x-input-error :messages="$errors->get('quantity')" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Catatan transaksi (opsional)"></textarea>
                            <x-input-error :messages="$errors->get('notes')" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" @click="showAddModal = false" class="btn btn-outline">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    </section>
</x-app-layout>
