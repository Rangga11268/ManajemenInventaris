<x-app-layout>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-16" x-data="{
        showEditModal: false,
        editSupplier: {},
        editAction: ''
    }">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Data Supplier</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-supplier-modal')"
                class="btn btn-primary">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Data
            </button>
        </div>

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @elseif (session('update'))
            <x-alert type="update" :message="session('update')" />
        @elseif (session('delete'))
            <x-alert type="delete" :message="session('delete')" />
        @endif

        <div class="table-container">
            <div class="table-header flex justify-between items-center">
                <h3 class="table-title">Daftar Supplier</h3>
                <div class="relative">
                    <x-search-form route="supplier.index" placeholder="Cari supplier..." />
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Supplier</th>
                            <th>Contact Person</th>
                            <th>Phone Number</th>
                            <th>Address</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $index => $supplier)
                            <tr wire:key="{{ $supplier->id }}">
                                <td>{{ ($suppliers->currentPage() - 1) * $suppliers->perPage() + $loop->iteration }}</td>
                                <td>{{ $supplier->nama_supplier }}</td>
                                <td>{{ $supplier->contact_person }}</td>
                                <td>{{ $supplier->phone_number }}</td>
                                <td>{{ $supplier->address }}</td>
                                <td class="text-center">
                                    <button
                                        @click="
                                            showEditModal = true;
                                            editSupplier = {{ json_encode($supplier) }};
                                            editAction = '{{ route('supplier.update', $supplier->id) }}';
                                            $dispatch('open-modal', 'edit-supplier-modal');
                                        "
                                        class="btn btn-icon btn-outline mr-2">
                                        <i class="fa-solid fa-edit"></i>
                                    </button>
                                    <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-outline">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-500">
                                    Tidak ada data supplier yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($suppliers->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $suppliers->links() }}
                </div>
            @endif
        </div>

        <x-modal name="add-supplier-modal" focusable>
            <form method="post" action="{{ route('supplier.store') }}" class="modal-content">
                @csrf
                
                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Tambah Data Supplier') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600 mb-6">
                        {{ __('Silakan isi form di bawah untuk menambahkan data supplier baru.') }}
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="nama_supplier" value="{{ __('Nama Supplier') }}" />
                            <x-text-input id="nama_supplier" name="nama_supplier" type="text" class="form-control mt-1"
                                placeholder="{{ __('Nama Supplier') }}" autofocus />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('nama_supplier')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="contact_person" value="{{ __('Contact Person') }}" />
                            <x-text-input id="contact_person" name="contact_person" type="text" class="form-control mt-1"
                                placeholder="{{ __('Contact Person') }}" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('contact_person')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="phone_number" value="{{ __('Phone Number') }}" />
                            <x-text-input id="phone_number" name="phone_number" type="text" class="form-control mt-1"
                                placeholder="{{ __('Phone Number') }}" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('phone_number')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="address" value="{{ __('Address') }}" />
                            <x-text-input id="address" name="address" type="text" class="form-control mt-1"
                                placeholder="{{ __('Address') }}" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('address')" />
                        </div>
                    </div>
                </div>

                <div class="modal-footer flex justify-end space-x-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="btn btn-outline">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="btn btn-primary">
                        {{ __('Simpan Supplier') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-supplier-modal" focusable>
            <form x-bind:action="editAction" method="post" class="modal-content">
                @csrf
                @method('PUT')
                
                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Edit Data Supplier') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600 mb-6">
                        {{ __('Silakan isi form di bawah untuk mengedit data supplier.') }}
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="edit_nama_supplier" value="{{ __('Nama Supplier') }}" />
                            <x-text-input id="edit_nama_supplier" name="nama_supplier" type="text" class="form-control mt-1"
                                placeholder="{{ __('Nama Supplier') }}" x-bind:value="editSupplier.nama_supplier" autofocus />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('nama_supplier')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="edit_contact_person" value="{{ __('Contact Person') }}" />
                            <x-text-input id="edit_contact_person" name="contact_person" type="text" class="form-control mt-1"
                                placeholder="{{ __('Contact Person') }}" x-bind:value="editSupplier.contact_person" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('contact_person')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="edit_phone_number" value="{{ __('Phone Number') }}" />
                            <x-text-input id="edit_phone_number" name="phone_number" type="text" class="form-control mt-1"
                                placeholder="{{ __('Phone Number') }}" x-bind:value="editSupplier.phone_number" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('phone_number')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="edit_address" value="{{ __('Address') }}" />
                            <x-text-input id="edit_address" name="address" type="text" class="form-control mt-1"
                                placeholder="{{ __('Address') }}" x-bind:value="editSupplier.address" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('address')" />
                        </div>
                    </div>
                </div>

                <div class="modal-footer flex justify-end space-x-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="btn btn-outline">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="btn btn-primary">
                        {{ __('Simpan Perubahan') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>
    </section>

</x-app-layout>
