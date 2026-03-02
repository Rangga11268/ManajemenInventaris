<x-app-layout>
    <section class="max-w-7xl mx-auto px-6 py-8" x-data="{
        showAddModal: false,
        showEditModal: false,
        showDeleteModal: false,
        deleteAction: '',
        deleteName: '',
        editSupplier: { id: '', nama_supplier: '', contact_person: '', phone_number: '', address: '' },
        editAction: '',
        openEdit(supplier) {
            this.editSupplier = { ...supplier };
            this.editAction = '{{ url('supplier') }}/' + supplier.id;
            this.showEditModal = true;
        },
        openDelete(id, name) {
            this.deleteAction = '{{ url('supplier') }}/' + id;
            this.deleteName = name;
            this.showDeleteModal = true;
        }
    }">

        {{-- Alert --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Supplier</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola data supplier inventaris</p>
            </div>
            @role('admin')
                <button @click="showAddModal = true" class="btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Supplier
                </button>
            @endrole
        </div>

        {{-- Search --}}
        <div class="mb-5">
            <x-search-form action="{{ route('supplier.index') }}" placeholder="Cari supplier..." :value="$search ?? ''" />
        </div>

        {{-- Table --}}
        <div class="table-container">
            <div class="table-responsive overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px">No</th>
                            <th>Nama Supplier</th>
                            <th>Contact Person</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th class="text-right" style="width: 180px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $index => $supplier)
                            <tr>
                                <td>{{ $suppliers->firstItem() + $index }}</td>
                                <td class="font-medium text-gray-900">{{ $supplier->nama_supplier }}</td>
                                <td>{{ $supplier->contact_person ?? '-' }}</td>
                                <td>{{ $supplier->phone_number ?? '-' }}</td>
                                <td>{{ Str::limit($supplier->address, 40) ?? '-' }}</td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('supplier.show', $supplier->id) }}"
                                            class="btn btn-outline btn-sm" title="Detail">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        @role('admin')
                                            <button @click="openEdit({{ $supplier->toJson() }})"
                                                class="btn btn-outline btn-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button
                                                @click="openDelete({{ $supplier->id }}, '{{ $supplier->nama_supplier }}')"
                                                class="btn btn-secondary btn-sm" style="color: var(--danger);">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @endrole
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">
                                    Tidak ada data supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($suppliers->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $suppliers->links() }}
                </div>
            @endif
        </div>

        {{-- Add Modal --}}
        <div x-show="showAddModal" x-cloak class="modal-overlay" x-transition.opacity>
            <div class="modal-content" @click.away="showAddModal = false" x-transition>
                <div class="modal-header">
                    <h3 class="modal-title">Tambah Supplier</h3>
                    <button @click="showAddModal = false" class="modal-close">&times;</button>
                </div>
                <form action="{{ route('supplier.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Nama Supplier <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_supplier" class="form-control"
                                placeholder="Masukkan nama supplier" required>
                            <x-input-error :messages="$errors->get('nama_supplier')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">Contact Person</label>
                            <input type="text" name="contact_person" class="form-control"
                                placeholder="Nama kontak person">
                            <x-input-error :messages="$errors->get('contact_person')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone_number" class="form-control" placeholder="Nomor telepon">
                            <x-input-error :messages="$errors->get('phone_number')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Alamat supplier (opsional)"></textarea>
                            <x-input-error :messages="$errors->get('address')" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" @click="showAddModal = false" class="btn btn-outline">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Edit Modal --}}
        <div x-show="showEditModal" x-cloak class="modal-overlay" x-transition.opacity>
            <div class="modal-content" @click.away="showEditModal = false" x-transition>
                <div class="modal-header">
                    <h3 class="modal-title">Edit Supplier</h3>
                    <button @click="showEditModal = false" class="modal-close">&times;</button>
                </div>
                <form :action="editAction" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Nama Supplier <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_supplier" x-model="editSupplier.nama_supplier"
                                class="form-control" required>
                            <x-input-error :messages="$errors->get('nama_supplier')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">Contact Person</label>
                            <input type="text" name="contact_person" x-model="editSupplier.contact_person"
                                class="form-control">
                            <x-input-error :messages="$errors->get('contact_person')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone_number" x-model="editSupplier.phone_number"
                                class="form-control">
                            <x-input-error :messages="$errors->get('phone_number')" />
                        </div>
                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" x-model="editSupplier.address" class="form-control" rows="3"></textarea>
                            <x-input-error :messages="$errors->get('address')" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" @click="showEditModal = false" class="btn btn-outline">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete Confirmation Modal --}}
        <div x-show="showDeleteModal" x-cloak class="modal-overlay" x-transition.opacity>
            <div class="modal-content max-w-sm" @click.away="showDeleteModal = false" x-transition>
                <div class="modal-header">
                    <h3 class="modal-title">Konfirmasi Hapus</h3>
                    <button @click="showDeleteModal = false" class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Hapus Supplier?</p>
                            <p class="text-sm text-gray-500 mt-1">Supplier <strong x-text="deleteName"></strong> akan
                                dihapus permanen. Riwayat transaksi yang menggunakan supplier ini tidak akan terhapus.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" @click="showDeleteModal = false" class="btn btn-outline">Batal</button>
                    <form :action="deleteAction" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-primary"
                            style="background: var(--danger); border-color: var(--danger);">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>

    </section>
</x-app-layout>
