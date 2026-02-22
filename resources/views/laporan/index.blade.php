<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">

        <div class="page-header">
            <div>
                <h1 class="page-title">Laporan</h1>
                <p class="text-sm text-gray-500 mt-1">Ringkasan transaksi stok & kondisi inventaris</p>
            </div>
        </div>

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('laporan.index') }}" class="table-container p-5 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="form-group mb-0">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->nama_category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Jenis</label>
                    <select name="type" class="form-control">
                        <option value="">Semua</option>
                        <option value="in" @selected(request('type') === 'in')>Masuk</option>
                        <option value="out" @selected(request('type') === 'out')>Keluar</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end mt-4 gap-2">
                <a href="{{ route('laporan.index') }}" class="btn btn-outline">Reset</a>
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
            </div>
        </form>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
            <div class="dashboard-card stat-card">
                <div class="card-icon blue">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <p class="card-title">Total Transaksi</p>
                <p class="card-value">{{ $totalTx }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon green">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 11l5-5m0 0l5 5m-5-5v12" />
                    </svg>
                </div>
                <p class="card-title">Stok Masuk</p>
                <p class="card-value" style="color:#059669">{{ $totalIn }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon orange">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                    </svg>
                </div>
                <p class="card-title">Stok Keluar</p>
                <p class="card-value" style="color:#dc2626">{{ $totalOut }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon purple">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="card-title">Nilai Stok</p>
                <p class="card-value" style="font-size: 1.25rem; line-height: 1.75rem;">Rp
                    {{ number_format($totalStockValue, 0, ',', '.') }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon orange">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>
                <p class="card-title">Stok Rendah</p>
                <p class="card-value" style="color:#f59e0b">{{ $lowStockCount }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon" style="background: #fee2e2; color: #dc2626;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="card-title">Stok Habis</p>
                <p class="card-value" style="color:#dc2626">{{ $emptyStockCount }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

            {{-- Top 10 Products --}}
            <div class="table-container">
                <div class="table-header px-5 py-4">
                    <h3 class="table-title">Top 10 Produk (Pergerakan Stok)</h3>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Produk</th>
                                <th class="text-center">Total Keluar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $i => $tp)
                                <tr>
                                    <td class="text-gray-400">{{ $i + 1 }}</td>
                                    <td class="font-medium">{{ $tp->product->nama_product ?? '-' }}</td>
                                    <td class="text-center text-gray-700">{{ $tp->total_movement }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-gray-400 py-6">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Category Breakdown --}}
            <div class="table-container">
                <div class="table-header px-5 py-4">
                    <h3 class="table-title">Breakdown Kategori</h3>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Keluar</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoryBreakdown as $cb)
                                <tr>
                                    <td class="font-medium">{{ $cb->category->nama_category ?? '-' }}</td>
                                    <td class="text-center text-gray-700">{{ $cb->total_in }}</td>
                                    <td class="text-center text-gray-700">{{ $cb->total_out }}</td>
                                    <td class="text-right font-semibold text-gray-700">
                                        {{ $cb->total_in + $cb->total_out }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-gray-400 py-6">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Transaction List --}}
        <div class="table-container">
            <div class="table-header px-5 py-4">
                <h3 class="table-title">Riwayat Transaksi Stok</h3>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th class="text-center">Qty</th>
                            <th>Keterangan</th>
                            <th>Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                            <tr>
                                <td class="text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($tx->created_at)->format('d/m/Y H:i') }}
                                </td>
                                <td class="font-medium">{{ $tx->product->nama_product ?? '-' }}</td>
                                <td>
                                    @if ($tx->type === 'in')
                                        <span class="badge badge-success">Masuk</span>
                                    @else
                                        <span class="badge badge-danger">Keluar</span>
                                    @endif
                                </td>
                                <td class="text-center font-semibold">{{ $tx->quantity }}</td>
                                <td class="text-sm text-gray-500">{{ $tx->notes ?? '-' }}</td>
                                <td class="text-sm text-gray-500">{{ $tx->user->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-gray-400 py-8">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0121 9.414V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Tidak ada transaksi dalam periode ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($transactions->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $transactions->appends(request()->query())->links() }}
                </div>
            @endif
        </div>

    </section>
</x-app-layout>
