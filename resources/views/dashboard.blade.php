<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">
        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="text-sm text-gray-500 mt-1">Ringkasan data inventaris Anda</p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="dashboard-card stat-card animate-fade-in">
                <div class="card-icon blue">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div class="card-title">Total Produk</div>
                <div class="card-value">{{ $totalProducts }}</div>
            </div>

            <div class="dashboard-card stat-card animate-fade-in">
                <div class="card-icon orange">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="card-title">Total Supplier</div>
                <div class="card-value">{{ $totalSuppliers }}</div>
            </div>

            <div class="dashboard-card stat-card animate-fade-in">
                <div class="card-icon green">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <div class="card-title">Total Kategori</div>
                <div class="card-value">{{ $totalCategories }}</div>
            </div>

            <div class="dashboard-card stat-card animate-fade-in">
                <div class="card-icon purple">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="card-title">Total Stok</div>
                <div class="card-value">{{ $totalStockQuantity }}</div>
            </div>
        </div>

        {{-- Tables --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Recent Transactions --}}
            <div class="table-container animate-fade-in">
                <div class="table-header">
                    <h3 class="table-title">Aktivitas Terbaru</h3>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTransactions as $transaction)
                                <tr>
                                    <td class="font-medium text-gray-900">
                                        {{ $transaction->product->nama_product ?? 'N/A' }}</td>
                                    <td>
                                        @if ($transaction->type == 'in')
                                            <span class="badge badge-success">Masuk</span>
                                        @else
                                            <span class="badge badge-danger">Keluar</span>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-8 text-gray-400">Belum ada aktivitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Low Stock --}}
            <div class="table-container animate-fade-in">
                <div class="table-header">
                    <h3 class="table-title">Stok Rendah</h3>
                    <span class="badge badge-warning">≤ 10 unit</span>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-right">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockProducts as $product)
                                <tr>
                                    <td class="font-medium text-gray-900">{{ $product->nama_product }}</td>
                                    <td class="text-right">
                                        <span class="badge badge-danger">{{ $product->quantity }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-8 text-gray-400">Semua stok aman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
