<x-guest-layout>
    <div class="mb-5 text-sm text-gray-500 leading-relaxed">
        Terima kasih telah mendaftar! Sebelum memulai, verifikasi email Anda dengan mengklik link yang telah kami kirim.
        Jika tidak menerima email, kami akan kirim ulang.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm font-medium text-green-600 bg-green-50 border border-green-200 rounded-lg p-3">
            Link verifikasi baru telah dikirim ke email Anda.
        </div>
    @endif

    <div class="flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Kirim Ulang Email
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="auth-link">Keluar</button>
        </form>
    </div>
</x-guest-layout>
