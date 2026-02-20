<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Inventaris') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/custom.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white">

    {{-- Navigation --}}
    <nav class="landing-nav">
        <div class="landing-nav-inner">
            <a href="/" class="landing-logo">
                <div class="landing-logo-box">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span>Inventaris</span>
            </a>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="landing-hero">
        <h1>
            Kelola Inventaris<br>
            <span class="gradient-text">Lebih Cerdas & Efisien</span>
        </h1>
        <p>
            Sistem manajemen inventaris modern untuk membantu Anda melacak stok barang, mengelola supplier, dan
            menganalisis pergerakan barang secara real-time.
        </p>
        <div class="flex items-center justify-center gap-3 flex-wrap">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary">Mulai Sekarang</a>
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk ke Akun</a>
            @endauth
        </div>
    </section>

    {{-- Features --}}
    <section class="landing-features">
        <div class="feature-card">
            <div class="feature-icon" style="background: #eef2ff; color: #4f46e5;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h3>Manajemen Produk</h3>
            <p>Kelola semua produk dengan mudah termasuk kategori, SKU, harga, dan jumlah stok dalam satu dashboard
                terpusat.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon" style="background: #d1fae5; color: #059669;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
            </div>
            <h3>Pelacakan Stok Real-time</h3>
            <p>Catat setiap pergerakan stok masuk dan keluar secara otomatis dengan validasi stok untuk mencegah
                kehabisan barang.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon" style="background: #f3e8ff; color: #7c3aed;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <h3>Dashboard Analitik</h3>
            <p>Dapatkan insight dari dashboard yang menampilkan statistik produk, stok rendah, dan aktivitas transaksi
                terbaru.</p>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="landing-footer">
        <p>&copy; {{ date('Y') }} Manajemen Inventaris. Dibuat dengan Laravel.</p>
    </footer>

</body>

</html>
