<x-app-layout>
    <section class="max-w-6xl mx-auto px-4 py-8 m:ml-64 mt-14" x-data="{
        showEditModal: false,
        editProduct: {},
        editAction: '',
        deleteAction: ''
    }">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-gray-200">Data product</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-product-modal')"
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

        <x-modal name="add-product-modal" focusable>
            <form method="post" action="{{ route('product.store') }}" class="p-6">
                @csrf

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Tambah data product') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Silakan isi form di bawah untuk menambahkan data product baru.') }}
                </p>

                <div class="mt-2">
                    <x-input-label for="nama_product" value="{{ __('Nama product:') }}" />

                    <x-text-input id="nama_product" name="nama_product" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Nama product') }}" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('nama_product')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="sku" value="{{ __('Sku:') }}" />

                    <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('SKU product') }}" />

                    <x-input-error class="mt-2" :messages="$errors->get('sku')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="description" value="{{ __('Deskripsi product:') }}" />

                    <x-textarea-input id="description" name="description" class="mt-1 block w-full"
                        placeholder="{{ __('Deskripsi product') }}">{{ old('description') }}</x-textarea-input>

                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="category_id" value="{{ __('Kategori:') }}" />

                    <x-select-input id="category_id" name="category_id" class="mt-1 block w-full" :options="$categories->pluck('nama_category', 'id')" />

                    <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                </div>


                <div class="mt-2">
                    <x-input-label for="price" value="{{ __('Harga:') }}" />

                    <x-text-input id="price" name="price" type="number" class="mt-1 block w-full"
                        placeholder="{{ __('Harga product') }}" />

                    <x-input-error class="mt-2" :messages="$errors->get('price')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="quantity" value="{{ __('Jumlah:') }}" />

                    <x-text-input id="quantity" name="quantity" type="number" class="mt-1 block w-full"
                        placeholder="{{ __('Jumlah product') }}" />

                    <x-input-error class="mt-2" :messages="$errors->get('quantity')" />
                </div>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="ms-3">
                        {{ __('Simpan Produk') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-product-modal" focusable>
            <form x-bind:action="editAction" method="post" class="p-6">
                @csrf
                @method('PUT')

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Edit data product') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Silakan isi form di bawah untuk mengedit data producr.') }}
                </p>

                <div class="mt-6">
                    <x-input-label for="nama_product" value="{{ __('Nama product:') }}" />

                    <x-text-input id="edit_nama_product" name="nama_product" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Nama nama product') }}" x-bind:value="editProduct.nama_product"
                        autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('nama_product')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="sku" value="{{ __('SKU:') }}" />

                    <x-text-input id="edit_sku" name="sku" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('SKU product') }}" x-bind:value="editProduct.sku" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('sku')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="description" value="{{ __('Deskripsi product:') }}" />

                    <x-textarea-input id="edit_description" name="description" class="mt-1 block w-full"
                        placeholder="{{ __('Deskripsi product') }}" x-bind:value="editProduct.description" />

                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="price" value="{{ __('Harga:') }}" />

                    <x-text-input id="edit_price" name="price" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Harga product') }}" x-bind:value="editProduct.price" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('price')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="quantity" value="{{ __('Jumlah Product:') }}" />

                    <x-text-input id="edit_quantity" name="quantity" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Jumlah product') }}" x-bind:value="editProduct.quantity" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('quantity')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="edit_category_id" value="{{ __('Kategori Product:') }}" />

                    <x-select-input id="edit_category_id" name="category_id" class="mt-1 block w-full"
                        :options="$categories->pluck('nama_category', 'id')" x-bind:value="editProduct.category_id" />

                    <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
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

        <x-modal name="confirm-product-deletion" focusable>
            <form x-bind:action="deleteAction" method="post" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Apakah Anda yakin ingin menghapus produk ini?') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Setelah produk dihapus, semua sumber daya dan datanya akan dihapus secara permanen.') }}
                </p>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3">
                        {{ __('Hapus Produk') }}
                    </x-danger-button>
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
                            Nama Product
                        </th>
                        <th scope="col" class="px-6 py-3">
                            SKU
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Deskripsi Product
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Harga
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Jumlah Product
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Aksi
                        </th>
                    </tr>
                </x-slot>
                <x-slot name="tbody">
                    @forelse ($products as $index => $product)
                        <tr wire:key="{{ $product->id }}"
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">{{ $product->nama_product }}</td>
                            <td class="px-6 py-4">{{ $product->sku }}</td>
                            <td class="px-6 py-4">{{ $product->description }}</td>
                            <td class="px-6 py-4">Rp.{{ $product->price }}</td>
                            <td class="px-6 py-4">{{ $product->quantity }}</td>
                            <td class="px-6 py-4">{{ $product->category->nama_category }}</td>
                            <td class="px-6 py-4 text-center">
                                <button
                                    @click="
                                        showEditModal = true;
                                        editProduct = {{ json_encode($product) }};
                                        editAction = '{{ route('product.update', $product->id) }}';
                                        $dispatch('open-modal', 'edit-product-modal');
                                    "
                                    class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Edit</button>
                                <button
                                    @click="
                                        deleteAction = '{{ route('product.destroy', $product->id) }}';
                                        $dispatch('open-modal', 'confirm-product-deletion');
                                    "
                                    class="font-medium text-red-600 dark:text-red-500 hover:underline ml-2">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data product yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </x-slot>


                @if ($products->hasPages())
                    <div class="p-4 border-t dark:border-gray-600 shadow-lg">
                        {{ $products->links() }}
                    </div>
                @endif

            </x-table-layout>
        </div>

    </section>
</x-app-layout>
