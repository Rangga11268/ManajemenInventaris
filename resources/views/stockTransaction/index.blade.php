<x-app-layout>
    <section class="max-w-6xl mx-auto px-4 py-8 m:ml-64 mt-14" x-data="{
        showEditModal: false,
        editStockTransaction: {},
        editAction: ''
    }">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-gray-200">Data barang masuk dan keluar</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-stock-modal')"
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

        <x-modal name="add-stock-modal" focusable>
            <form method="post" action="{{ route('stockTransaction.store') }}" class="p-6">
                @csrf

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Tambah data transaksi barang masuk dan keluar') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Silakan isi form di bawah untuk menambahkan data transaksi barang masuk dan keluar baru.') }}
                </p>

                <div class="mt-2">
                    <x-input-label for="product_id" value="{{ __('Product:') }}" />

                    <x-select-input id="product_id" name="product_id" class="mt-1 block w-full" :options="$products->pluck('nama_product', 'id')" />

                    <x-input-error class="mt-2" :messages="$errors->get('product_id')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="supplier_id" value="{{ __('Nama supplier:') }}" />

                    <x-select-input id="supplier_id" name="supplier_id" class="mt-1 block w-full" :options="$suppliers->pluck('nama_supplier', 'id')" />

                    <x-input-error class="mt-2" :messages="$errors->get('supplier_id')" />
                </div>


                <div class="mt-2">
                    <x-input-label for="type" value="{{ __('Status:') }}" />

                    <x-select-input id="type" name="type" class="mt-1 block w-full" :options="['in' => 'Barang Masuk', 'out' => 'Barang Keluar']" />

                    <x-input-error class="mt-2" :messages="$errors->get('type')" />
                </div>


                <div class="mt-2">
                    <x-input-label for="quantity" value="{{ __('Jumlah Barang:') }}" />

                    <x-text-input id="quantity" name="quantity" type="number" class="mt-1 block w-full"
                        placeholder="{{ __('Jumlah barang') }}" />

                    <x-input-error class="mt-2" :messages="$errors->get('quantity')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="notes" value="{{ __('Notes:') }}" />

                    <x-textarea-input id="notes" name="notes" class="mt-1 block w-full"
                        placeholder="{{ __('Notes barang') }}">{{ old('notes') }}</x-textarea-input>

                    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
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



    </section>
</x-app-layout>
