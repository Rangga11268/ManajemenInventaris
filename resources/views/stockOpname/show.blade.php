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
                <h1 class="page-title">Detail Stock Opname</h1>
                <p class="text-sm text-gray-500 mt-1">
                    {{ \Carbon\Carbon::parse($stockOpname->tanggal)->translatedFormat('d F Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                @if ($stockOpname->status === 'draft')
                    <span class="badge badge-warning">Draft</span>
                @else
                    <span class="badge badge-success">Finalisasi</span>
                @endif

                @role('admin')
                    @if ($stockOpname->status === 'draft')
                        <form action="{{ route('stockOpname.finalize', $stockOpname) }}" method="POST"
                            onsubmit="return confirm('Finalisasi opname ini? Stok produk akan otomatis disesuaikan.')">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Finalisasi
                            </button>
                        </form>
                    @endif
                @endrole
            </div>
        </div>

        {{-- Flash --}}
        @if (session('success'))
            <div class="alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-danger mb-4">{{ session('error') }}</div>
        @endif

        {{-- Meta --}}
        <div class="table-container p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Dibuat Oleh</p>
                    <p class="font-medium text-gray-800">{{ $stockOpname->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tanggal</p>
                    <p class="font-medium text-gray-800">
                        {{ \Carbon\Carbon::parse($stockOpname->tanggal)->translatedFormat('d F Y') }}</p>
                </div>
                @if ($stockOpname->finalized_at)
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Difinalisasi</p>
                        <p class="font-medium text-gray-800">
                            {{ \Carbon\Carbon::parse($stockOpname->finalized_at)->translatedFormat('d F Y, H:i') }}</p>
                    </div>
                @endif
                @if ($stockOpname->catatan)
                    <div class="sm:col-span-3">
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Catatan</p>
                        <p class="text-gray-700">{{ $stockOpname->catatan }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Summary cards --}}
        @php
            $totalItems = $stockOpname->items->count();
            $withDiff = $stockOpname->items->where('selisih', '!=', 0)->count();
            $surplus = $stockOpname->items->where('selisih', '>', 0)->count();
            $defisit = $stockOpname->items->where('selisih', '<', 0)->count();
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="dashboard-card stat-card">
                <div class="card-icon blue">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <p class="card-title">Total Produk</p>
                <p class="card-value">{{ $totalItems }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon orange">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>
                <p class="card-title">Ada Selisih</p>
                <p class="card-value" style="color:#f59e0b">{{ $withDiff }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon green">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <p class="card-title">Surplus (+)</p>
                <p class="card-value" style="color:#059669">{{ $surplus }}</p>
            </div>
            <div class="dashboard-card stat-card">
                <div class="card-icon" style="background: #fee2e2; color: #dc2626;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                    </svg>
                </div>
                <p class="card-title">Defisit (–)</p>
                <p class="card-value" style="color:#dc2626">{{ $defisit }}</p>
            </div>
        </div>

        {{-- Items Table --}}
        <div class="table-container">
            <div class="table-header px-5 py-4">
                <h3 class="table-title">Item Opname</h3>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th>SKU</th>
                            <th>Satuan</th>
                            <th class="text-center">Stok Sistem</th>
                            <th class="text-center">Stok Fisik</th>
                            <th class="text-center">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stockOpname->items->sortByDesc(fn($i) => abs($i->selisih)) as $i => $item)
                            <tr>
                                <td class="text-gray-400">{{ $i + 1 }}</td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if ($item->product && $item->product->photo)
                                            <img src="{{ asset('storage/' . $item->product->photo) }}"
                                                class="w-8 h-8 rounded-lg object-cover border border-gray-200"
                                                alt="">
                                        @endif
                                        <span
                                            class="font-medium text-gray-900">{{ $item->product->nama_product ?? '(produk dihapus)' }}</span>
                                    </div>
                                </td>
                                <td><code
                                        class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $item->product->sku ?? '-' }}</code>
                                </td>
                                <td>{{ $item->product->unit ?? '-' }}</td>
                                <td class="text-center text-gray-700">{{ $item->qty_system }}</td>
                                <td class="text-center text-gray-700">{{ $item->qty_actual }}</td>
                                <td class="text-center font-bold">
                                    @if ($item->selisih > 0)
                                        <span style="color:#059669">+{{ $item->selisih }}</span>
                                    @elseif($item->selisih < 0)
                                        <span style="color:#dc2626">{{ $item->selisih }}</span>
                                    @else
                                        <span style="color:#94a3b8">0</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</x-app-layout>
