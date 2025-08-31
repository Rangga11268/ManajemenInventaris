<x-app-layout>
    <section class="max-w-6xl mx-auto px-4 py-8 m:ml-64 mt-14" x-data="{
        showEditModal: false,
        editSupplier: {},
        editAction: ''
    }">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-gray-200">Data Supplier</h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-supplier-modal')"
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

        <x-modal name="add-supplier-modal" focusable>
            <form method="post" action="{{ route('supplier.store') }}" class="p-6">
                @csrf

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Tambah data supplier') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Silakan isi form di bawah untuk menambahkan data supplier baru.') }}
                </p>

                <div class="mt-2">
                    <x-input-label for="nama_supplier" value="{{ __('Nama Supplier:') }}" />

                    <x-text-input id="nama_supplier" name="nama_supplier" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Nama Supplier') }}" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('nama_supplier')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="contact_person" value="{{ __('Contact person:') }}" />

                    <x-text-input id="contact_person" name="contact_person" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Contact person') }}" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('contact_person')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="phone_number" value="{{ __('Phone number:') }}" />

                    <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Phone number') }}" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
                </div>

                <div class="mt-2">
                    <x-input-label for="address" value="{{ __('Address:') }}" />

                    <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Address') }}" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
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


        <x-modal name="edit-supplier-modal" focusable>
            <form x-bind:action="editAction" method="post" class="p-6">
                @csrf
                @method('PUT')

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Edit Supplier') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Silakan isi form di bawah untuk mengedit data supplier.') }}
                </p>

                <div class="mt-6">
                    <x-input-label for="nama_supplier" value="{{ __('Nama Supplier:') }}" />

                    <x-text-input id="edit_nama_supplier" name="nama_supplier" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Nama nama Supplier') }}" x-bind:value="editSupplier.nama_supplier"
                        autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('nama_supplier')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="contact_person" value="{{ __('Contact Person:') }}" />

                    <x-text-input id="edit_contact_person" name="contact_person" type="text"
                        class="mt-1 block w-full" placeholder="{{ __('Contact Person') }}"
                        x-bind:value="editSupplier.contact_person" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('contact_person')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="phone_number" value="{{ __('Phone Number:') }}" />

                    <x-text-input id="edit_phone_number" name="phone_number" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Phone Number') }}" x-bind:value="editSupplier.phone_number" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
                </div>

                <div class="mt-6">
                    <x-input-label for="address" value="{{ __('Address:') }}" />

                    <x-text-input id="edit_address" name="address" type="text" class="mt-1 block w-full"
                        placeholder="{{ __('Address') }}" x-bind:value="editSupplier.address" autofocus />

                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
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
                            Nama Supplier
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Contact Person
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Phone Number
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Address
                        </th>
                        <th scope="col" class="px-6 py-3 text-center">
                            Aksi
                        </th>
                    </tr>
                </x-slot>
                <x-slot name="tbody">
                    @forelse ($suppliers as $index => $supplier)
                        <tr wire:key="{{ $supplier->id }}"
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ ($suppliers->currentPage() - 1) * $suppliers->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">{{ $supplier->nama_supplier }}</td>
                            <td class="px-6 py-4">{{ $supplier->contact_person }}</td>
                            <td class="px-6 py-4">{{ $supplier->phone_number }}</td>
                            <td class="px-6 py-4">{{ $supplier->address }}</td>
                            <td class="px-6 py-4 text-center">
                                <button
                                    @click="
                                        showEditModal = true;
                                        editSupplier = {{ json_encode($supplier) }};
                                        editAction = '{{ route('supplier.update', $supplier->id) }}';
                                        $dispatch('open-modal', 'edit-supplier-modal');
                                    "
                                    class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Edit</button>
                                <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST"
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
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data supplier yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </x-slot>


                @if ($suppliers->hasPages())
                    <div class="p-4 border-t dark:border-gray-600 shadow-lg">
                        {{ $suppliers->links() }}
                    </div>
                @endif

            </x-table-layout>
        </div>

    </section>

</x-app-layout>
