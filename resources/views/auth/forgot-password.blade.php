<x-guest-layout>
    <div class="mb-5 text-sm text-gray-500 leading-relaxed">
        Lupa password? Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div class="form-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <x-primary-button class="w-full justify-center">
            Kirim Link Reset
        </x-primary-button>

        <p class="text-center text-sm text-gray-500">
            <a href="{{ route('login') }}" class="auth-link">Kembali ke halaman login</a>
        </p>
    </form>
</x-guest-layout>
