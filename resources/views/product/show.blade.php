<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">
        {{-- Header --}}
        <div class="page-header">
            <div>
                <a href="{{ route('product.index') }}"
                    class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Produk
                </a>
                <h1 class="page-title">{{ $product->nama_product }}</h1>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Product Info --}}
            <div class="detail-card animate-fade-in">
                <div class="detail-card-header">
                    <h3 class="table-title">Informasi Produk</h3>
                    @if ($product->isLowStock())
                        <span class="badge badge-danger">Stok Rendah</span>
                    @else
                        <span class="badge badge-success">Stok Aman</span>
                    @endif
                </div>
                <div class="detail-card-body">
                    {{-- Photo --}}
                    @if ($product->photo)
                        <div class="mb-4 flex justify-center">
                            <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->nama_product }}"
                                class="w-full max-h-48 object-contain rounded-xl border border-gray-100 bg-slate-50 p-2">
                        </div>
                    @else
                        <div class="mb-4 flex justify-center">
                            <div
                                class="w-full h-36 rounded-xl bg-slate-100 flex items-center justify-center border border-gray-100">
                                <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        </div>
                    @endif

                    <div class="flex justify-center gap-2 mb-6">
                        <a href="{{ route('product.print-barcode', $product->id) }}" target="_blank"
                            class="btn btn-secondary text-sm py-1.5 px-3">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Barcode
                        </a>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">SKU</span>
                        <span class="detail-value"><code
                                class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $product->sku }}</code></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Barcode</span>
                        <span class="detail-value flex flex-col items-end gap-2">
                            {!! DNS1D::getBarcodeHTML($product->sku, 'C128', 1.5, 40) !!}
                            <span class="text-xs text-gray-500">{{ $product->sku }}</span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">QR Code</span>
                        <span class="detail-value">
                            {!! DNS2D::getBarcodeHTML($product->sku, 'QRCODE', 3, 3) !!}
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Kategori</span>
                        <span class="detail-value">{{ $product->category->nama_category ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Satuan</span>
                        <span class="detail-value"><span
                                class="text-xs font-medium text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">{{ $product->unit ?? 'pcs' }}</span></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Harga</span>
                        <span class="detail-value font-semibold">Rp
                            {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Stok Saat Ini</span>
                        <span class="detail-value">
                            @if ($product->quantity <= 0)
                                <span class="badge badge-danger">Habis (0)</span>
                            @elseif($product->isLowStock())
                                <span class="badge badge-warning">{{ $product->quantity }}</span>
                            @else
                                <span class="badge badge-success">{{ $product->quantity }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Stok Minimum</span>
                        <span class="detail-value">{{ $product->min_stock }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Deskripsi</span>
                        <span class="detail-value">{{ $product->description ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Dibuat</span>
                        <span
                            class="detail-value text-sm text-gray-500">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Diperbarui</span>
                        <span
                            class="detail-value text-sm text-gray-500">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Stock Transaction History --}}
            <div class="table-container animate-fade-in lg:col-span-2">
                <div class="table-header">
                    <h3 class="table-title">Riwayat Transaksi Stok</h3>
                    <span class="badge badge-info">{{ $product->stockTransactions->count() }} transaksi terakhir</span>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th class="text-right">Jumlah</th>
                                <th>Supplier</th>
                                <th>Dicatat Oleh</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->stockTransactions as $transaction)
                                <tr>
                                    <td class="text-sm text-gray-500 whitespace-nowrap">
                                        {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if ($transaction->type == 'in')
                                            <span class="badge badge-success">Masuk</span>
                                        @else
                                            <span class="badge badge-danger">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-medium">{{ $transaction->quantity }}</td>
                                    <td>{{ $transaction->supplier->nama_supplier ?? '-' }}</td>
                                    <td class="text-sm text-gray-500">{{ $transaction->user->name ?? '-' }}</td>
                                    <td class="text-sm">{{ Str::limit($transaction->notes, 40) ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-8 text-gray-400">
                                        Belum ada riwayat transaksi untuk produk ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
