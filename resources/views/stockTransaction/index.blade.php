<x-app-layout>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-16" x-data="{
        showEditModal: false,
        editStockTransaction: {},
        editAction: ''
    }">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Data Barang Masuk dan Keluar</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-stock-modal')"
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
        @elseif ($errors->has('quantity'))
            <x-alert type="error" :message="$errors->first('quantity')" />
        @endif

        <div class="table-container">
            <div class="table-header flex justify-between items-center">
                <h3 class="table-title">Daftar Transaksi</h3>
                <div class="relative">
                    <x-search-form route="stockTransaction.index" placeholder="Cari transaksi..." />
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Supplier</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockTransactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration + $stockTransactions->firstItem() - 1 }}</td>
                                <td>{{ $transaction->product->nama_product ?? 'N/A' }}</td>
                                <td>{{ $transaction->supplier->nama_supplier ?? 'N/A' }}</td>
                                <td>
                                    @if ($transaction->type == 'in')
                                        <span class="badge badge-success">Barang Masuk</span>
                                    @else
                                        <span class="badge badge-danger">Barang Keluar</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->quantity }}</td>
                                <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                                <td>{{ $transaction->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-8 text-gray-500">
                                    Tidak ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-200">
                {{ $stockTransactions->links() }}
            </div>
        </div>

        <x-modal name="add-stock-modal" focusable>
            <form method="post" action="{{ route('stockTransaction.store') }}" class="modal-content">
                @csrf
                
                <div class="modal-header">
                    <h2 class="modal-title">{{ __('Tambah Data Transaksi') }}</h2>
                </div>

                <div class="modal-body">
                    <p class="text-gray-600 mb-6">
                        {{ __('Silakan isi form di bawah untuk menambahkan data transaksi baru.') }}
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="product_id" value="{{ __('Produk') }}" />
                            <x-select-input id="product_id" name="product_id" class="form-control form-select mt-1" :options="$products->pluck('nama_product', 'id')" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('product_id')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="supplier_id" value="{{ __('Supplier') }}" />
                            <x-select-input id="supplier_id" name="supplier_id" class="form-control form-select mt-1" :options="$suppliers->pluck('nama_supplier', 'id')" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('supplier_id')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <x-input-label for="type" value="{{ __('Tipe Transaksi') }}" />
                            <x-select-input id="type" name="type" class="form-control form-select mt-1" :options="['in' => 'Barang Masuk', 'out' => 'Barang Keluar']" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('type')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="quantity" value="{{ __('Jumlah') }}" />
                            <x-text-input id="quantity" name="quantity" type="number" class="form-control mt-1"
                                placeholder="{{ __('Jumlah barang') }}" />
                            <x-input-error class="form-error mt-2" :messages="$errors->get('quantity')" />
                        </div>
                    </div>

                    <div class="form-group">
                        <x-input-label for="notes" value="{{ __('Catatan') }}" />
                        <x-textarea-input id="notes" name="notes" class="form-control mt-1"
                            placeholder="{{ __('Catatan') }}">{{ old('notes') }}</x-textarea-input>
                        <x-input-error class="form-error mt-2" :messages="$errors->get('notes')" />
                    </div>
                </div>

                <div class="modal-footer flex justify-end space-x-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="btn btn-outline">
                        {{ __('Batal') }}
                    </x-secondary-button>

                    <x-primary-button class="btn btn-primary">
                        {{ __('Simpan Transaksi') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>
    </section>
</x-app-layout>