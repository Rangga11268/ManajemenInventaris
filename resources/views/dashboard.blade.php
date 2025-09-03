<x-app-layout>

    <section class="max-w-6xl mx-auto px-4 py-8 m:ml-64 mt-14">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-gray-200">Dashboard</h2>
        </div>

        <div class="py-5">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-500 dark:text-gray-400">Total Produk</h3>
                        <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ $totalProducts }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-500 dark:text-gray-400">Total Supplier</h3>
                        <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ $totalSuppliers }}
                        </p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-500 dark:text-gray-400">Total Kategori</h3>
                        <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ $totalCategories }}
                        </p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-500 dark:text-gray-400">Total Kuantitas Stok</h3>
                        <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                            {{ $totalStockQuantity }}</p>
                    </div>
                </div>


                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-xl font-semibold mb-4">Aktivitas Terbaru</h3>
                            <div class="relative overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                    <thead
                                        class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-4 py-3">Produk</th>
                                            <th scope="col" class="px-4 py-3">Tipe</th>
                                            <th scope="col" class="px-4 py-3">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentTransactions as $transaction)
                                            <tr class="border-b dark:border-gray-700">
                                                <td class="px-4 py-3">{{ $transaction->product->nama_product ?? 'N/A' }}
                                                </td>
                                                <td class="px-4 py-3">
                                                    @if ($transaction->type == 'in')
                                                        <span
                                                            class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Masuk</span>
                                                    @else
                                                        <span
                                                            class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">Keluar</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3">{{ $transaction->quantity }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-3 text-center">Tidak ada aktivitas
                                                    terbaru.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

            
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-xl font-semibold mb-4">Produk Stok Rendah</h3>
                            <div class="relative overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                    <thead
                                        class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-4 py-3">Produk</th>
                                            <th scope="col" class="px-4 py-3">Sisa Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($lowStockProducts as $product)
                                            <tr class="border-b dark:border-gray-700">
                                                <td class="px-4 py-3">{{ $product->nama_product }}</td>
                                                <td class="px-4 py-3 font-bold text-red-500">{{ $product->quantity }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="px-4 py-3 text-center">Tidak ada produk dengan
                                                    stok rendah.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
