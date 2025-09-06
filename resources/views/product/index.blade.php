<x-app-layout>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-16" x-data="{
        showEditModal: false,
        editProduct: {},
        editAction: '',
        deleteAction: ''
    }">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Data Produk</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-product-modal')"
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

        <x-modal name="add-product-modal" focusable>
            <form method="post" action="{{ route('product.store') }}" class="modal-content">
                @csrf

                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Tambah Data Produk') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600 mb-6">
                        {{ __('Silakan isi form di bawah untuk menambahkan data produk baru.') }}
                    </p>

                    <div class="form-group">
                        <x-input-label for="nama_product" value="{{ __('Nama Produk') }}" />
                        <x-text-input id="nama_product" name="nama_product" type="text" class="form-control mt-1"
                            placeholder="{{ __('Nama produk') }}" autofocus />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('nama_product')" />
                    </div>

                    <div class="form-group">
                        <x-input-label for="sku" value="{{ __('SKU') }}" />
                        <x-text-input id="sku" name="sku" type="text" class="form-control mt-1"
                            placeholder="{{ __('SKU produk') }}" />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('sku')" />
                    </div>

                    <div class="form-group">
                        <x-input-label for="description" value="{{ __('Deskripsi Produk') }}" />
                        <x-textarea-input id="description" name="description" class="form-control mt-1"
                            placeholder="{{ __('Deskripsi produk') }}">{{ old('description') }}</x-textarea-input>
                        <x-input-error class="form-error mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="category_id" value="{{ __('Kategori') }}" />
                            <x-select-input id="category_id" name="category_id" class="form-control form-select mt-1"
                                :options="$categories->pluck('nama_category', 'id')" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('category_id')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="price" value="{{ __('Harga') }}" />
                            <x-text-input id="price" name="price" type="number" class="form-control mt-1"
                                placeholder="{{ __('Harga produk') }}" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('price')" />
                        </div>
                    </div>

                    <div class="form-group">
                        <x-input-label for="quantity" value="{{ __('Jumlah') }}" />
                        <x-text-input id="quantity" name="quantity" type="number" class="form-control mt-1"
                            placeholder="{{ __('Jumlah produk') }}" />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('quantity')" />
                    </div>
                </div>

                <div class="modal-footer flex justify-end space-x-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="btn btn-outline">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="btn btn-primary">
                        {{ __('Simpan Produk') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="edit-product-modal" focusable>
            <form x-bind:action="editAction" method="post" class="modal-content">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Edit Data Produk') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600 mb-6">
                        {{ __('Silakan isi form di bawah untuk mengedit data produk.') }}
                    </p>

                    <div class="form-group">
                        <x-input-label for="edit_nama_product" value="{{ __('Nama Produk') }}" />
                        <x-text-input id="edit_nama_product" name="nama_product" type="text"
                            class="form-control mt-1" placeholder="{{ __('Nama produk') }}"
                            x-bind:value="editProduct.nama_product" autofocus />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('nama_product')" />
                    </div>

                    <div class="form-group">
                        <x-input-label for="edit_sku" value="{{ __('SKU') }}" />
                        <x-text-input id="edit_sku" name="sku" type="text" class="form-control mt-1"
                            placeholder="{{ __('SKU produk') }}" x-bind:value="editProduct.sku" />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('sku')" />
                    </div>

                    <div class="form-group">
                        <x-input-label for="edit_description" value="{{ __('Deskripsi Produk') }}" />
                        <x-textarea-input id="edit_description" name="description" class="form-control mt-1"
                            placeholder="{{ __('Deskripsi produk') }}" x-bind:value="editProduct.description" />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="edit_price" value="{{ __('Harga') }}" />
                            <x-text-input id="edit_price" name="price" type="number" class="form-control mt-1"
                                placeholder="{{ __('Harga produk') }}" x-bind:value="editProduct.price" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('price')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="edit_quantity" value="{{ __('Jumlah') }}" />
                            <x-text-input id="edit_quantity" name="quantity" type="number"
                                class="form-control mt-1" placeholder="{{ __('Jumlah produk') }}"
                                x-bind:value="editProduct.quantity" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('quantity')" />
                        </div>
                    </div>

                    <div class="form-group">
                        <x-input-label for="edit_category_id" value="{{ __('Kategori') }}" />
                        <x-select-input id="edit_category_id" name="category_id"
                            class="form-control form-select mt-1" :options="$categories->pluck('nama_category', 'id')"
                            x-bind:value="editProduct.category_id" />
                        <x-input-error class="form-error mt-2" :messages="$errors->get('category_id')" />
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

        <x-modal name="confirm-product-deletion" focusable>
            <form x-bind:action="deleteAction" method="post" class="modal-content">
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Konfirmasi Hapus Produk') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600">
                        {{ __('Apakah Anda yakin ingin menghapus produk ini? Setelah produk dihapus, semua sumber daya dan datanya akan dihapus secara permanen.') }}
                    </p>
                </div>

                <div class="modal-footer flex justify-end space-x-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="btn btn-outline">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-danger-button class="btn btn-secondary">
                        {{ __('Hapus Produk') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>

        <div class="table-container">
            <div class="table-header flex justify-between items-center">
                <h3 class="table-title">Daftar Produk</h3>
                <div class="relative">
                    <x-search-form route="product.index" placeholder="Cari produk..." />
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>SKU</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Kategori</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $product)
                            <tr wire:key="{{ $product->id }}">
                                <td>{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>
                                <td>{{ $product->nama_product }}</td>
                                <td>{{ $product->sku }}</td>
                                <td>{{ $product->description }}</td>
                                <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ $product->category->nama_category }}</td>
                                <td class="text-center">
                                    <button
                                        @click="
                                            showEditModal = true;
                                            editProduct = {{ json_encode($product) }};
                                            editAction = '{{ route('product.update', $product->id) }}';
                                            $dispatch('open-modal', 'edit-product-modal');
                                        "
                                        class="btn btn-icon btn-outline mr-2">
                                        <i class="fa-solid fa-edit"></i>
                                    </button>
                                    <button
                                        @click="
                                            deleteAction = '{{ route('product.destroy', $product->id) }}';
                                            $dispatch('open-modal', 'confirm-product-deletion');
                                        "
                                        class="btn btn-icon btn-outline">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-gray-500">
                                    Tidak ada data produk yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
