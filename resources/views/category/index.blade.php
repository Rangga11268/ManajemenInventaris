<x-app-layout>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-16"
        x-data="{
            showEditModal: false,
            editCategory: {},
            editAction: ''
        }">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Data Kategori</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-category-modal')"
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
                <h3 class="table-title">Daftar Kategori</h3>
                <div class="relative">
                    <x-search-form route="category.index" placeholder="Cari kategori..." />
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr wire:key="{{ $category->id }}">
                                <td>{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</td>
                                <td>{{ $category->nama_category }}</td>
                                <td>{{ $category->description }}</td>
                                <td class="text-center">
                                    <button
                                        @click="
                                            showEditModal = true;
                                            editCategory = {{ json_encode($category) }};
                                            editAction = '{{ route('category.update', $category->id) }}';
                                            $dispatch('open-modal', 'edit-category-modal');
                                        "
                                        class="btn btn-icon btn-outline mr-2">
                                        <i class="fa-solid fa-edit"></i>
                                    </button>
                                    <form action="{{ route('category.destroy', $category->id) }}" method="POST"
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
                                <td colspan="4" class="text-center py-8 text-gray-500">
                                    Tidak ada data kategori yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>

        <x-modal name="add-category-modal" focusable>
            <form method="post" action="{{ route('category.store') }}" class="modal-content">
                @csrf

                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Tambah Kategori Baru') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600 mb-6">
                        {{ __('Silakan isi form di bawah untuk menambahkan kategori baru.') }}
                    </p>

                    <div class="form-group">
                        <x-input-label for="nama_category" value="{{ __('Nama Kategori') }}" />
                        <x-text-input id="nama_category" name="nama_category" type="text" class="form-control mt-1"
                            placeholder="{{ __('Nama Kategori') }}" autofocus />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('nama_category')" />
                    </div>

                    <div class="form-group">
                        <x-input-label for="description" value="{{ __('Deskripsi Kategori') }}" />
                        <x-text-input id="description" name="description" type="text" class="form-control mt-1"
                            placeholder="{{ __('Deskripsi Kategori') }}" />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('description')" />
                    </div>
                </div>

                <div class="modal-footer flex justify-end space-x-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="btn btn-outline">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="btn btn-primary">
                        {{ __('Simpan Kategori') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-category-modal" focusable>
            <form x-bind:action="editAction" method="post" class="modal-content">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Edit Kategori') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600 mb-6">
                        {{ __('Silakan isi form di bawah untuk mengedit kategori.') }}
                    </p>

                    <div class="form-group">
                        <x-input-label for="edit_nama_category" value="{{ __('Nama Kategori') }}" />
                        <x-text-input id="edit_nama_category" name="nama_category" type="text"
                            class="form-control mt-1" placeholder="{{ __('Nama Kategori') }}"
                            x-bind:value="editCategory.nama_category" autofocus />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('nama_category')" />
                    </div>

                    <div class="form-group">
                        <x-input-label for="edit_description" value="{{ __('Deskripsi Kategori') }}" />
                        <x-text-input id="edit_description" name="description" type="text" class="form-control mt-1"
                            placeholder="{{ __('Deskripsi Kategori') }}" x-bind:value="editCategory.description" />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('description')" />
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
