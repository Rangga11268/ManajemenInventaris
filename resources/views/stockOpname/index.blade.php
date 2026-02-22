<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif

        <div class="page-header">
            <div>
                <h1 class="page-title">Stock Opname</h1>
                <p class="text-sm text-gray-500 mt-1">Hitung fisik stok dan sesuaikan dengan data sistem</p>
            </div>
            @role('admin')
                <a href="{{ route('stockOpname.create') }}" class="btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Opname Baru
                </a>
            @endrole
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Dibuat Oleh</th>
                            <th class="text-center">Total Item</th>
                            <th class="text-center">Item Selisih</th>
                            <th class="text-center">Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($opnames as $i => $opname)
                            <tr>
                                <td>{{ $opnames->firstItem() + $i }}</td>
                                <td class="font-medium">{{ $opname->tanggal->format('d M Y') }}</td>
                                <td>{{ $opname->user->name ?? '-' }}</td>
                                <td class="text-center">{{ $opname->items_count ?? '—' }}</td>
                                <td class="text-center">
                                    @if (($opname->items_with_diff_count ?? 0) > 0)
                                        <span class="font-semibold"
                                            style="color:#f59e0b">{{ $opname->items_with_diff_count }}</span>
                                    @else
                                        <span class="text-gray-400">0</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($opname->status === 'finalized')
                                        <span class="badge badge-success">Finalisasi</span>
                                    @else
                                        <span class="badge badge-warning">Draft</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('stockOpname.show', $opname->id) }}"
                                        class="btn btn-outline btn-sm">
                                        Detail
                                    </a>
                                    @role('admin')
                                        @if ($opname->status === 'draft')
                                            <form action="{{ route('stockOpname.destroy', $opname->id) }}" method="POST"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-secondary btn-sm"
                                                    style="color:var(--danger)"
                                                    onclick="return confirm('Hapus opname ini?')">Hapus</button>
                                            </form>
                                        @endif
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 text-gray-400">
                                    Belum ada data stock opname.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($opnames->hasPages())
                <div class="p-4 border-t border-gray-100">{{ $opnames->links() }}</div>
            @endif
        </div>
    </section>
</x-app-layout>
