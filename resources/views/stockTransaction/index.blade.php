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
        @elseif ($errors->has('quantity'))
            <x-alert type="error" :message="$errors->first('quantity')" />
        @endif

        <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-6">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Produk</th>
                        <th scope="col" class="px-6 py-3">Supplier</th>
                        <th scope="col" class="px-6 py-3">Tipe</th>
                        <th scope="col" class="px-6 py-3">Jumlah</th>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockTransactions as $transaction)
                        <tr
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $loop->iteration + $stockTransactions->firstItem() - 1 }}
                            </th>
                            <td class="px-6 py-4">{{ $transaction->product->nama_product ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $transaction->supplier->nama_supplier ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                @if ($transaction->type == 'in')
                                    <span
                                        class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Barang
                                        Masuk</span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">Barang
                                        Keluar</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">{{ $transaction->quantity }}</td>
                            <td class="px-6 py-4">{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4">{{ $transaction->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td colspan="7" class="px-6 py-4 text-center">
                                Tidak ada data transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $stockTransactions->links() }}
        </div>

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
