<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Log Aktivitas</h1>
                <p class="text-sm text-gray-500 mt-1">Riwayat seluruh aktivitas perubahan data dalam sistem</p>
            </div>
        </div>

        {{-- Filters --}}
        <form action="{{ route('activityLog.index') }}" method="GET" class="filter-bar mb-6">
            <div class="form-group">
                <label class="form-label">Cari Deskripsi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari deskripsi..."
                        class="form-control pl-9" />
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Aksi</label>
                <select name="action" class="form-control form-select">
                    <option value="">Semua Aksi</option>
                    <option value="create" {{ ($action ?? '') === 'create' ? 'selected' : '' }}>Tambah Data</option>
                    <option value="update" {{ ($action ?? '') === 'update' ? 'selected' : '' }}>Ubah Data</option>
                    <option value="delete" {{ ($action ?? '') === 'delete' ? 'selected' : '' }}>Hapus Data</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}" class="form-control" />
            </div>
            <div class="form-group">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $dateTo ?? '' }}" class="form-control" />
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('activityLog.index') }}" class="btn btn-outline btn-sm">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-container">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Deskripsi</th>
                            <th style="width:120px">Aksi</th>
                            <th>Model</th>
                            <th>Pengguna</th>
                            <th style="width:170px">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $i => $log)
                            <tr>
                                <td class="text-slate-400 text-xs">{{ $logs->firstItem() + $i }}</td>
                                <td>
                                    <span class="font-medium text-slate-800">{{ $log->description }}</span>
                                </td>
                                <td>
                                    @if ($log->action === 'create')
                                        <span class="badge badge-success">Tambah</span>
                                    @elseif ($log->action === 'update')
                                        <span class="badge badge-warning">Ubah</span>
                                    @else
                                        <span class="badge badge-danger">Hapus</span>
                                    @endif
                                </td>
                                <td>
                                    @php $model = class_basename($log->model_type); @endphp
                                    <span
                                        class="text-xs font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $model }}
                                        #{{ $log->model_id }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">
                                            {{ substr($log->user?->name ?? '?', 0, 1) }}
                                        </div>
                                        <span class="text-sm text-slate-700">{{ $log->user?->name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-sm text-slate-600">{{ $log->created_at->format('d/m/Y') }}</span>
                                    <span
                                        class="text-xs text-slate-400 ml-1">{{ $log->created_at->format('H:i') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-16 text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="font-medium">Belum ada aktivitas tercatat</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>

    </section>
</x-app-layout>
