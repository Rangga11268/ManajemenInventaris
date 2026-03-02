<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8" x-data="{
        showAddModal: false,
        showEditModal: false,
        showDeleteModal: false,
        deleteAction: '',
        deleteName: '',
        editProduct: { id: '', nama_product: '', sku: '', description: '', price: '', quantity: '', category_id: '', min_stock: 10, unit: 'pcs', photo: null },
        editAction: '',
        openEdit(product) {
            this.editProduct = { ...product, min_stock: product.min_stock || 10 };
            this.editAction = '{{ url('product') }}/' + product.id;
            this.showEditModal = true;
        },
        openDelete(product) {
            this.deleteAction = '{{ url('product') }}/' + product.id;
            this.deleteName = product.nama_product;
            this.showDeleteModal = true;
        }
    }">

        {{-- Alert --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Produk</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola data produk inventaris</p>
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
                        <a href="{{ route('export.products.excel') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Excel (.xlsx)
                        </a>
                        <a href="{{ route('export.products.pdf') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            PDF (.pdf)
                        </a>
                    </div>
                </div>
                @role('admin')
                    <form action="{{ route('import.products') }}" method="POST" enctype="multipart/form-data"
                        class="inline-block ml-2">
                        @csrf
                        <label class="btn btn-outline btn-sm cursor-pointer">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v16h16V4H4zm4 4h8v8H8V8z" />
                            </svg>
                            Import Excel/CSV
                            <input type="file" name="file" accept=".xlsx,.csv" class="hidden"
                                onchange="this.form.submit()">
                        </label>
                    </form>
                @endrole
                @role('admin')
                    <button @click="showAddModal = true" class="btn btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Produk
                    </button>
                @endrole
            </div>
        </div>

        {{-- Search --}}
        <div class="mb-4">
            <x-search-form action="{{ route('product.index') }}" placeholder="Cari produk..." :value="$search ?? ''" />
        </div>

        {{-- Category Filter --}}
        <form action="{{ route('product.index') }}" method="GET" class="filter-bar">
            @if ($search)
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control form-select" style="min-width: 180px;"
                        onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ ($categoryFilter ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="min_stock" class="form-control" placeholder="Min"
                        value="{{ request('min_stock') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Stok Maksimum</label>
                    <input type="number" name="max_stock" class="form-control" placeholder="Max"
                        value="{{ request('max_stock') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Input</label>
                    <input type="date" name="created_at" class="form-control"
                        value="{{ request('created_at') }}">
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
                @if ($categoryFilter || request('min_stock') || request('max_stock') || request('created_at'))
                    <a href="{{ route('product.index', ['search' => $search]) }}"
                        class="btn btn-outline btn-sm ml-2">Reset Filter</a>
                @endif
            </div>
        </form>

        {{-- Table --}}
        <div class="table-container">
            <div class="table-responsive overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px">No</th>
                            <th>Nama Produk</th>
                            <th>SKU</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-right" style="width: 180px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $product)
                            <tr>
                                <td>{{ $products->firstItem() + $index }}</td>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        @if ($product->photo)
                                            <img src="{{ asset('storage/' . $product->photo) }}"
                                                class="w-9 h-9 rounded-lg object-cover shrink-0 border border-gray-200"
                                                alt="{{ $product->nama_product }}">
                                        @else
                                            <div
                                                class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center shrink-0 border border-gray-100">
                                                <svg class="w-4 h-4 text-slate-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                        @endif
                                        <span class="font-medium text-gray-900">{{ $product->nama_product }}</span>
                                    </div>
                                </td>
                                <td><code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $product->sku }}</code>
                                </td>
                                <td>{{ $product->category->nama_category ?? '-' }}</td>
                                <td><span
                                        class="text-xs font-medium text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">{{ $product->unit ?? 'pcs' }}</span>
                                </td>
                                <td class="text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($product->quantity <= 0)
                                        <span class="badge badge-danger">Habis</span>
                                    @elseif ($product->isLowStock())
                                        <span class="badge badge-warning">{{ $product->quantity }}</span>
                                    @else
                                        <span class="badge badge-success">{{ $product->quantity }}</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('product.print-barcode', $product->id) }}" target="_blank"
                                            class="btn btn-outline btn-sm" title="Cetak Barcode">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('product.show', $product->id) }}"
                                            class="btn btn-outline btn-sm" title="Detail">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        @role('admin')
                                            <button @click="openEdit({{ $product->toJson() }})"
                                                class="btn btn-outline btn-sm" title="Edit">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button @click="openDelete({{ $product->toJson() }})"
                                                class="btn btn-secondary btn-sm" style="color: var(--danger);"
                                                title="Hapus">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @endrole
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-gray-400">
                                    Tidak ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($products->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

        {{-- Add Modal --}}
        <div x-show="showAddModal" x-cloak class="modal-overlay" x-transition.opacity>
            <div class="modal-content" @click.away="showAddModal = false" x-transition>
                <div class="modal-header">
                    <h3 class="modal-title">Tambah Produk</h3>
                    <button @click="showAddModal = false" class="modal-close">&times;</button>
                </div>
                <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_product" class="form-control"
                                    placeholder="Nama produk" required>
                                <x-input-error :messages="$errors->get('nama_product')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">SKU <span class="text-red-500">*</span></label>
                                <input type="text" name="sku" class="form-control" placeholder="Kode SKU"
                                    required>
                                <x-input-error :messages="$errors->get('sku')" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                                <select name="category_id" class="form-control form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->nama_category }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Satuan <span class="text-red-500">*</span></label>
                                <select name="unit" class="form-control form-select" required>
                                    <option value="pcs">pcs</option>
                                    <option value="unit">unit</option>
                                    <option value="box">box</option>
                                    <option value="lusin">lusin</option>
                                    <option value="kg">kg</option>
                                    <option value="gram">gram</option>
                                    <option value="liter">liter</option>
                                    <option value="ml">ml</option>
                                    <option value="meter">meter</option>
                                    <option value="rim">rim</option>
                                    <option value="set">set</option>
                                </select>
                                <x-input-error :messages="$errors->get('unit')" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi produk (opsional)"></textarea>
                            <x-input-error :messages="$errors->get('description')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">Foto Produk</label>
                            <input type="file" name="photo" class="form-control"
                                accept="image/jpeg,image/png,image/jpg,image/webp">
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WebP. Maks 2MB.</p>
                            <x-input-error :messages="$errors->get('photo')" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="form-group">
                                <label class="form-label">Harga <span class="text-red-500">*</span></label>
                                <input type="number" name="price" class="form-control" placeholder="0"
                                    min="0" required>
                                <x-input-error :messages="$errors->get('price')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Stok Awal <span class="text-red-500">*</span></label>
                                <input type="number" name="quantity" class="form-control" placeholder="0"
                                    min="0" required>
                                <x-input-error :messages="$errors->get('quantity')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Stok Minimum</label>
                                <input type="number" name="min_stock" class="form-control" placeholder="10"
                                    min="0" value="10">
                                <x-input-error :messages="$errors->get('min_stock')" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" @click="showAddModal = false" class="btn btn-outline">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Edit Modal --}}
        <div x-show="showEditModal" x-cloak class="modal-overlay" x-transition.opacity>
            <div class="modal-content" @click.away="showEditModal = false" x-transition>
                <div class="modal-header">
                    <h3 class="modal-title">Edit Produk</h3>
                    <button @click="showEditModal = false" class="modal-close">&times;</button>
                </div>
                <form :action="editAction" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_product" x-model="editProduct.nama_product"
                                    class="form-control" required>
                                <x-input-error :messages="$errors->get('nama_product')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">SKU <span class="text-red-500">*</span></label>
                                <input type="text" name="sku" x-model="editProduct.sku" class="form-control"
                                    required>
                                <x-input-error :messages="$errors->get('sku')" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                                <select name="category_id" x-model="editProduct.category_id"
                                    class="form-control form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->nama_category }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Satuan <span class="text-red-500">*</span></label>
                                <select name="unit" x-model="editProduct.unit" class="form-control form-select"
                                    required>
                                    <option value="pcs">pcs</option>
                                    <option value="unit">unit</option>
                                    <option value="box">box</option>
                                    <option value="lusin">lusin</option>
                                    <option value="kg">kg</option>
                                    <option value="gram">gram</option>
                                    <option value="liter">liter</option>
                                    <option value="ml">ml</option>
                                    <option value="meter">meter</option>
                                    <option value="rim">rim</option>
                                    <option value="set">set</option>
                                </select>
                                <x-input-error :messages="$errors->get('unit')" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" x-model="editProduct.description" class="form-control" rows="3"></textarea>
                            <x-input-error :messages="$errors->get('description')" />
                        </div>
                        <div class="form-group">
                            <div x-show="editProduct.photo" class="mb-3">
                                <label class="form-label">Foto Saat Ini</label>
                                <div class="flex items-center gap-3">
                                    <img :src="'/storage/' + editProduct.photo"
                                        class="w-16 h-16 rounded-lg object-cover border border-gray-200">
                                    <span class="text-xs text-gray-500">Upload foto baru untuk mengganti.</span>
                                </div>
                            </div>
                            <label class="form-label"
                                x-text="editProduct.photo ? 'Ganti Foto' : 'Foto Produk'"></label>
                            <input type="file" name="photo" class="form-control"
                                accept="image/jpeg,image/png,image/jpg,image/webp">
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WebP. Maks 2MB. Kosongkan jika
                                tidak ingin mengganti.</p>
                            <x-input-error :messages="$errors->get('photo')" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="form-group">
                                <label class="form-label">Harga <span class="text-red-500">*</span></label>
                                <input type="number" name="price" x-model="editProduct.price"
                                    class="form-control" min="0" required>
                                <x-input-error :messages="$errors->get('price')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Stok <span class="text-red-500">*</span></label>
                                <input type="number" name="quantity" x-model="editProduct.quantity"
                                    class="form-control" min="0" required>
                                <x-input-error :messages="$errors->get('quantity')" />
                            </div>
                            <div class="form-group">
                                <label class="form-label">Stok Minimum</label>
                                <input type="number" name="min_stock" x-model="editProduct.min_stock"
                                    class="form-control" min="0">
                                <x-input-error :messages="$errors->get('min_stock')" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" @click="showEditModal = false" class="btn btn-outline">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete Confirmation Modal --}}
        <div x-show="showDeleteModal" x-cloak class="modal-overlay" x-transition.opacity>
            <div class="modal-content" style="max-width: 420px;" @click.away="showDeleteModal = false" x-transition>
                <div class="modal-body text-center py-6">
                    <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Hapus Produk</h3>
                    <p class="text-gray-500 text-sm">Apakah Anda yakin ingin menghapus produk <strong
                            x-text="deleteName" class="text-gray-900"></strong>? Data akan dipindahkan ke arsip.</p>
                </div>
                <div class="modal-footer justify-center">
                    <button type="button" @click="showDeleteModal = false" class="btn btn-outline">Batal</button>
                    <form :action="deleteAction" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-primary"
                            style="background: var(--danger); border-color: var(--danger);">Hapus</button>
                    </form>
                </div>
            </div>
        </div>

    </section>
</x-app-layout>
