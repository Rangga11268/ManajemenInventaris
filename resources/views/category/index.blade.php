<x-app-layout>

    <section class="max-w-6xl mx-auto px-4 py-8 m:ml-64 mt-14"
        x-data="{
            showEditModal: false,
            editCategory: {},
            editAction: ''
        }">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-gray-200">Data Kategori</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-category-modal')"
                class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Tambah Data
            </button>
        </div>

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @elseif (session('update'))
            <x-alert type="update" :message="session('update')" />
        @elseif (session('delete'))
            <x-alert type="delete" :message="session('delete')" />
        @endif

        {{-- <x-search-form :action="route('category.index')" name="nama_category" placeholder="Cari kategori..." class="mt-4" /> --}}



        <x-modal name="add-category-modal" focusable>
            <form method="post" action="{{ route('category.store') }}" class="p-6">
                @csrf

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Tambah Kategori Baru') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Silakan isi form di bawah untuk menambahkan kategori baru.') }}
                </p>

                <div class="mt-6">
                    <x-input-label for="nama_category" value="{{ __('Nama Kategori') }}" />

                    <x-text-input id="nama_category" name="nama_category" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Nama Kategori') }}" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('nama_category')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="description" value="{{ __('Deskripsi Kategori') }}" />

                    <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Deskripsi Kategori') }}" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="ms-3">
                        {{ __('Simpan Kategori') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-category-modal" focusable>
            <form x-bind:action="editAction" method="post" class="p-6">
                @csrf
                @method('PUT')

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Edit Kategori Baru') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Silakan isi form di bawah untuk mengedit kategori.') }}
                </p>

                <div class="mt-6">
                    <x-input-label for="nama_category" value="{{ __('Nama Kategori') }}" />

                    <x-text-input id="edit_nama_category" name="nama_category" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Nama Kategori') }}" x-bind:value="editCategory.nama_category" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('nama_category')" />
                </div>
                <div class="mt-6">
                    <x-input-label for="description" value="{{ __('Deskripsi Kategori') }}" />

                    <x-text-input id="edit_description" name="description" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Deskripsi Kategori') }}" x-bind:value="editCategory.description" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="ms-3">
                        {{ __('Simpan Kategori') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>

        <div>
            <x-table-layout>
                <x-slot name="thead">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            No
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Nama Kategori
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Deskripsi
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Aksi
                        </th>
                    </tr>
                </x-slot>
                <x-slot name="tbody">
                    @forelse ($categories as $index => $category)
                        <tr wire:key="{{ $category->id }}"
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">{{ $category->nama_category }}</td>
                            <td class="px-6 py-4">{{ $category->description }}</td>
                            <td class="px-6 py-4 text-center">
                                <button
                                    @click="
                                        showEditModal = true;
                                        editCategory = {{ json_encode($category) }};
                                        editAction = '{{ route('category.update', $category->id) }}';
                                        $dispatch('open-modal', 'edit-category-modal');
                                    "
                                    class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Edit</button>
                                <form action="{{ route('category.destroy', $category->id) }}" method="POST"
                                    class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="font-medium text-red-600 dark:text-red-500 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data kategori yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </x-slot>


                @if ($categories->hasPages())
                    <div class="p-4 border-t dark:border-gray-600 shadow-lg">
                        {{ $categories->links() }}
                    </div>
                @endif

            </x-table-layout>
        </div>

    </section>

</x-app-layout>
