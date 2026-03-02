<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">
        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="text-sm text-gray-500 mt-1">Ringkasan data inventaris Anda</p>
            </div>
            @if ($lowStockCount > 0)
                <a href="{{ route('product.index') }}" class="btn btn-outline"
                    style="color: var(--danger); border-color: var(--danger);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    {{ $lowStockCount }} Produk Stok Rendah
                </a>
            @endif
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
                <div class="card-value">{{ number_format($totalStockQuantity) }}</div>
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            {{-- Stock Movement Chart --}}
            <div class="chart-container animate-fade-in lg:col-span-2">
                <h3 class="table-title mb-4">Pergerakan Stok (7 Hari Terakhir)</h3>
                <canvas id="stockMovementChart"></canvas>
            </div>

            {{-- Category Distribution Chart --}}
            <div class="chart-container animate-fade-in">
                <h3 class="table-title mb-4">Distribusi Kategori</h3>
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        {{-- Tables --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            {{-- Recent Transactions --}}
            <div class="table-container animate-fade-in">
                <div class="table-header">
                    <h3 class="table-title">Transaksi Terbaru</h3>
                    <a href="{{ route('stockTransaction.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
                </div>
                <div class="table-responsive overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Tipe</th>
                                <th class="text-right">Jumlah</th>
                                <th>Oleh</th>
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
                                    <td class="text-right font-medium">{{ $transaction->quantity }}</td>
                                    <td class="text-sm text-gray-500">{{ $transaction->user->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-gray-400">Belum ada transaksi.</td>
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
                    @if ($lowStockCount > 0)
                        <span class="low-stock-badge">{{ $lowStockCount }}</span>
                    @else
                        <span class="badge badge-success">Aman</span>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Min</th>
                                <th class="text-right">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockProducts as $product)
                                <tr>
                                    <td class="font-medium text-gray-900">{{ $product->nama_product }}</td>
                                    <td class="text-center text-sm text-gray-500">{{ $product->min_stock }}</td>
                                    <td class="text-right">
                                        @if ($product->quantity <= 0)
                                            <span class="badge badge-danger">Habis</span>
                                        @else
                                            <span class="badge badge-warning">{{ $product->quantity }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-8 text-gray-400">Semua stok aman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Activity Log --}}
        <div class="table-container animate-fade-in">
            <div class="table-header">
                <h3 class="table-title">Aktivitas Terbaru</h3>
            </div>
            <div class="p-6">
                @if ($recentActivities->count() > 0)
                    <ul class="activity-feed">
                        @foreach ($recentActivities as $activity)
                            <li class="activity-item">
                                <div class="activity-dot {{ $activity->action }}"></div>
                                <div>
                                    <div class="activity-text">
                                        <strong>{{ $activity->user->name ?? 'System' }}</strong> —
                                        {{ $activity->description }}
                                    </div>
                                    <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-center text-gray-400 py-4">Belum ada aktivitas tercatat.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Stock Movement Chart
            const smCtx = document.getElementById('stockMovementChart').getContext('2d');
            new Chart(smCtx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                            label: 'Barang Masuk',
                            data: @json($chartStockIn),
                            backgroundColor: 'rgba(5, 150, 105, 0.7)',
                            borderColor: '#059669',
                            borderWidth: 1,
                            borderRadius: 4,
                        },
                        {
                            label: 'Barang Keluar',
                            data: @json($chartStockOut),
                            backgroundColor: 'rgba(220, 38, 38, 0.7)',
                            borderColor: '#dc2626',
                            borderWidth: 1,
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            },
                            grid: {
                                color: '#f1f5f9'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Category Distribution Chart
            const catCtx = document.getElementById('categoryChart').getContext('2d');
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($categoryLabels),
                    datasets: [{
                        data: @json($categoryCounts),
                        backgroundColor: ['#4f46e5', '#059669', '#d97706', '#dc2626', '#2563eb',
                            '#7c3aed', '#0891b2', '#be185d'
                        ],
                        borderWidth: 0,
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 12,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    cutout: '60%',
                }
            });
        });
    </script>
</x-app-layout>
