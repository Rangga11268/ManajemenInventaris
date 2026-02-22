<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">

        <div class="page-header">
            <div>
                <a href="{{ route('stockOpname.index') }}"
                    class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>
                <h1 class="page-title">Buat Stock Opname</h1>
                <p class="text-sm text-gray-500 mt-1">Masukkan jumlah stok fisik aktual untuk setiap produk</p>
            </div>
        </div>

        <form action="{{ route('stockOpname.store') }}" method="POST">
            @csrf

            {{-- Header Info --}}
            <div class="table-container p-6 mb-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group mb-0">
                        <label class="form-label">Tanggal Opname <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        <x-input-error :messages="$errors->get('tanggal')" />
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Catatan</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Opsional..."
                            value="{{ old('catatan') }}">
                    </div>
                </div>
            </div>

            {{-- Search filter --}}
            <div class="mb-4 flex items-center gap-3">
                <input type="text" id="searchProduct" class="form-control" style="max-width:320px"
                    placeholder="Cari produk...">
                <span class="text-sm text-gray-500" id="itemCount">{{ $products->count() }} produk</span>
            </div>

            {{-- Product Table --}}
            <div class="table-container mb-6">
                <div class="table-header px-5 py-4">
                    <h3 class="table-title">Daftar Produk</h3>
                    <p class="text-sm text-gray-400">Kolom "Stok Fisik" diisi dengan hasil hitung fisik di gudang</p>
                </div>
                <div class="table-responsive">
                    <table class="table" id="productTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>SKU</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok Sistem</th>
                                <th class="text-center" style="min-width:140px">Stok Fisik <span
                                        class="text-red-400">*</span></th>
                                <th class="text-center">Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr class="product-row"
                                    data-name="{{ strtolower($product->nama_product) }} {{ strtolower($product->sku) }}">
                                    <td>
                                        <div class="flex items-center gap-2">
                                            @if ($product->photo)
                                                <img src="{{ asset('storage/' . $product->photo) }}"
                                                    class="w-8 h-8 rounded-lg object-cover border border-gray-200"
                                                    alt="">
                                            @endif
                                            <span class="font-medium text-gray-900">{{ $product->nama_product }}</span>
                                        </div>
                                    </td>
                                    <td><code
                                            class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $product->sku }}</code>
                                    </td>
                                    <td>{{ $product->category->nama_category ?? '-' }}</td>
                                    <td class="text-center font-semibold">{{ $product->quantity }}</td>
                                    <td class="text-center">
                                        <input type="number" name="qty_actual[{{ $product->id }}]"
                                            class="form-control text-center qty-actual"
                                            style="max-width:100px;margin:0 auto" min="0"
                                            value="{{ $product->quantity }}" data-system="{{ $product->quantity }}"
                                            required>
                                    </td>
                                    <td class="text-center">
                                        <span class="selisih-display font-semibold text-sm" data-neutral="true">0</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('stockOpname.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Draft
                </button>
            </div>
        </form>
    </section>

    <script>
        // Live selisih calculation
        document.querySelectorAll('.qty-actual').forEach(function(input) {
            function updateSelisih() {
                const system = parseInt(input.dataset.system) || 0;
                const actual = parseInt(input.value) || 0;
                const diff = actual - system;
                const span = input.closest('tr').querySelector('.selisih-display');
                span.textContent = (diff > 0 ? '+' : '') + diff;
                span.style.color = diff > 0 ? '#059669' : diff < 0 ? '#dc2626' : '#94a3b8';
                span.dataset.neutral = diff === 0 ? 'true' : 'false';
            }
            input.addEventListener('input', updateSelisih);
            updateSelisih();
        });

        // Search/filter
        document.getElementById('searchProduct').addEventListener('input', function() {
            const q = this.value.toLowerCase();
            let visible = 0;
            document.querySelectorAll('.product-row').forEach(function(row) {
                const match = row.dataset.name.includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            document.getElementById('itemCount').textContent = visible + ' produk';
        });
    </script>
</x-app-layout>
