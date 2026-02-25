<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="page-header">
            <div>
                <a href="{{ route('supplier.index') }}"
                    class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Supplier
                </a>
                <h1 class="page-title">{{ $supplier->nama_supplier }}</h1>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Supplier Info --}}
            <div class="detail-card animate-fade-in">
                <div class="detail-card-header">
                    <h3 class="table-title">Informasi Supplier</h3>
                </div>
                <div class="detail-card-body">
                    <div class="flex justify-center mb-6">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nama Supplier</span>
                        <span class="detail-value font-semibold">{{ $supplier->nama_supplier }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Contact Person</span>
                        <span class="detail-value">{{ $supplier->contact_person ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">No. Telepon</span>
                        <span class="detail-value">
                            @if ($supplier->phone_number)
                                <a href="tel:{{ $supplier->phone_number }}"
                                    class="text-indigo-600 hover:underline">{{ $supplier->phone_number }}</a>
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Alamat</span>
                        <span class="detail-value text-sm">{{ $supplier->address ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Bergabung</span>
                        <span
                            class="detail-value text-sm text-gray-500">{{ $supplier->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>

                {{-- Summary Stats --}}
                <div class="px-5 pb-5 grid grid-cols-2 gap-3">
                    <div class="bg-green-50 border border-green-100 rounded-xl p-3 text-center">
                        <p class="text-xs text-green-600 font-medium mb-1">Total Masuk</p>
                        <p class="text-xl font-bold text-green-700">{{ number_format($totalIn) }}</p>
                    </div>
                    <div class="bg-red-50 border border-red-100 rounded-xl p-3 text-center">
                        <p class="text-xs text-red-600 font-medium mb-1">Total Keluar</p>
                        <p class="text-xl font-bold text-red-700">{{ number_format($totalOut) }}</p>
                    </div>
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 text-center">
                        <p class="text-xs text-blue-600 font-medium mb-1">Total Transaksi</p>
                        <p class="text-xl font-bold text-blue-700">{{ number_format($totalTx) }}</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-100 rounded-xl p-3 text-center">
                        <p class="text-xs text-purple-600 font-medium mb-1">Nilai Pembelian</p>
                        <p class="text-sm font-bold text-purple-700">Rp {{ number_format($totalValue, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Transaction History --}}
            <div class="table-container animate-fade-in lg:col-span-2">
                <div class="table-header">
                    <h3 class="table-title">Riwayat Transaksi</h3>
                    <span class="badge badge-info">{{ $transactions->total() }} total transaksi</span>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th class="text-right">Qty</th>
                                <th>Dicatat Oleh</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $tx)
                                <tr>
                                    <td class="text-sm text-gray-500 whitespace-nowrap">
                                        {{ $tx->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="font-medium text-gray-900">
                                        <a href="{{ route('product.show', $tx->product_id) }}"
                                            class="hover:text-indigo-600 hover:underline">
                                            {{ $tx->product->nama_product ?? '-' }}
                                        </a>
                                    </td>
                                    <td class="text-sm text-gray-500">
                                        {{ $tx->product->category->nama_category ?? '-' }}</td>
                                    <td>
                                        @if ($tx->type == 'in')
                                            <span class="badge badge-success">Masuk</span>
                                        @else
                                            <span class="badge badge-danger">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-semibold">{{ number_format($tx->quantity) }}</td>
                                    <td class="text-sm text-gray-500">{{ $tx->user->name ?? '-' }}</td>
                                    <td class="text-sm text-gray-400">{{ Str::limit($tx->notes, 35) ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-gray-400">
                                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                        </svg>
                                        Belum ada transaksi dari supplier ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($transactions->hasPages())
                    <div class="px-5 py-4 border-t border-gray-100">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>
    </section>
</x-app-layout>
