<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8">

        {{-- Alerts --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif

        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Manajemen Pengguna</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola akun dan role pengguna sistem</p>
            </div>
        </div>

        {{-- Search --}}
        <div class="mb-6">
            <x-search-form action="{{ route('user.index') }}" placeholder="Cari nama atau email..." :value="$search ?? ''" />
        </div>

        {{-- Table --}}
        <div class="table-container">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th style="width:140px;text-align:center">Role</th>
                            <th style="width:80px">Bergabung</th>
                            <th style="width:160px;text-align:center">Ubah Role</th>
                            <th style="width:80px;text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $i => $user)
                            <tr>
                                <td class="text-slate-400 text-xs">{{ $users->firstItem() + $i }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                                            {{ $user->hasRole('admin') ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-slate-800 text-sm">{{ $user->name }}</p>
                                            @if ($user->id === auth()->id())
                                                <span class="text-xs text-indigo-500 font-medium">(Anda)</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-slate-500 text-sm">{{ $user->email }}</td>
                                <td class="text-center">
                                    @if ($user->hasRole('admin'))
                                        <span class="badge" style="background:#eef2ff;color:#4338ca;">Admin</span>
                                    @elseif ($user->hasRole('staff'))
                                        <span class="badge badge-success">Staff</span>
                                    @else
                                        <span class="badge" style="background:#f1f5f9;color:#64748b;">—</span>
                                    @endif
                                </td>
                                <td class="text-slate-400 text-xs">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('user.updateRole', $user) }}" method="POST"
                                            class="flex items-center gap-2 justify-center">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-control form-select py-1.5 text-sm"
                                                style="min-width:100px">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->name }}"
                                                        {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                        {{ ucfirst($role->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Tidak bisa diubah</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('user.destroy', $user) }}" method="POST"
                                            onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-300">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-16 text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <p class="font-medium">Belum ada pengguna</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </section>
</x-app-layout>
