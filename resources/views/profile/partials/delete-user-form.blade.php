<section class="space-y-6">
    <header class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">
            {{ __('Hapus Akun') }}
        </h2>

        <p class="mt-1 text-gray-600">
            {{ __('Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. Sebelum menghapus akun, harap unduh data atau informasi yang ingin Anda simpan.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Hapus Akun') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
            @csrf
            @method('delete')
            
            <div class="modal-header">
                <h2 class="modal-title">{{ __('Apakah Anda yakin ingin menghapus akun?') }}</h2>
            </div>

            <div class="modal-body">
                <p class="text-gray-600 mb-6">
                    {{ __('Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. Harap masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun secara permanen.') }}
                </p>

                <div class="form-group">
                    <x-input-label for="password" value="{{ __('Kata Sandi') }}" class="sr-only" />
                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="form-control"
                        placeholder="{{ __('Kata Sandi') }}"
                    />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="form-error mt-2" />
                </div>
            </div>

            <div class="modal-footer flex justify-end space-x-3">
                <x-secondary-button x-on:click="$dispatch('close')" class="btn btn-outline">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button class="btn btn-secondary">
                    {{ __('Hapus Akun') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
