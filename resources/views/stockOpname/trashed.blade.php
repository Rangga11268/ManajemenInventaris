<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">
        <div class="page-header mb-6">
            <h1 class="page-title">Stock Opname Terhapus</h1>
            <a href="{{ route('stockOpname.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        </div>
        <div class="table-container">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>User</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($opnames as $index => $opname)
                            <tr>
                                <td>{{ $opnames->firstItem() + $index }}</td>
                                <td>{{ $opname->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $opname->user->name ?? '-' }}</td>
                                <td>{{ ucfirst($opname->status) }}</td>
                                <td>{{ Str::limit($opname->catatan, 40) }}</td>
                                <td class="text-right">
                                    <form action="{{ route('stockOpname.restore', $opname->id) }}" method="POST"
                                        style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm">Restore</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">Tidak ada data terhapus.</td>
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
