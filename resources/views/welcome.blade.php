<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Inventaris') }} — Sistem Manajemen Inventaris Modern</title>
    <meta name="description"
        content="Sistem manajemen inventaris modern untuk melacak stok barang, mengelola supplier, dan menganalisis pergerakan barang secara real-time.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/custom.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased lp-body">

    {{-- Navigation --}}
    <nav class="landing-nav" id="landing-nav">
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
                    <a href="{{ url('/dashboard') }}" class="lp-btn-primary">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="lp-btn-ghost">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="lp-btn-primary">Mulai Gratis</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="lp-hero">
        <div class="lp-hero-bg">
            <div class="lp-hero-blob lp-hero-blob-1"></div>
            <div class="lp-hero-blob lp-hero-blob-2"></div>
            <div class="lp-hero-grid"></div>
        </div>
        <div class="lp-hero-content">
            <div class="lp-badge">
                <span class="lp-badge-dot"></span>
                Sistem Inventaris Terpadu
            </div>
            <h1 class="lp-hero-title">
                Kelola Inventaris<br>
                <span class="lp-gradient-text">Lebih Cerdas & Efisien</span>
            </h1>
            <p class="lp-hero-sub">
                Platform manajemen inventaris modern — lacak stok, kelola supplier, analisis pergerakan barang,
                dan ekspor laporan semua dalam satu tempat.
            </p>
            <div class="lp-hero-cta">
                @auth
                    <a href="{{ url('/dashboard') }}" class="lp-btn-hero-primary">
                        Buka Dashboard
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="lp-btn-hero-primary">
                        Mulai Sekarang — Gratis
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('login') }}" class="lp-btn-hero-outline">Masuk ke Akun</a>
                @endauth
            </div>
            {{-- Stats --}}
            <div class="lp-hero-stats">
                <div class="lp-stat">
                    <span class="lp-stat-number">100%</span>
                    <span class="lp-stat-label">Berbasis Web</span>
                </div>
                <div class="lp-stat-divider"></div>
                <div class="lp-stat">
                    <span class="lp-stat-number">Real-time</span>
                    <span class="lp-stat-label">Update Stok</span>
                </div>
                <div class="lp-stat-divider"></div>
                <div class="lp-stat">
                    <span class="lp-stat-number">Excel & PDF</span>
                    <span class="lp-stat-label">Export Laporan</span>
                </div>
                <div class="lp-stat-divider"></div>
                <div class="lp-stat">
                    <span class="lp-stat-number">Multi-Role</span>
                    <span class="lp-stat-label">Admin & Staff</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="lp-section">
        <div class="lp-container">
            <div class="lp-section-label">Fitur Utama</div>
            <h2 class="lp-section-title">Semua yang Anda butuhkan<br>dalam satu platform</h2>
            <p class="lp-section-sub">Dirancang untuk kemudahan operasional gudang, toko, hingga distribusi.</p>

            <div class="lp-features-grid">
                <div class="lp-feature-card lp-feature-card--indigo">
                    <div class="lp-feature-icon" style="background:#eef2ff;color:#4f46e5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3>Manajemen Produk</h3>
                    <p>Kelola produk dengan SKU, kategori, foto, satuan, harga, dan batas stok minimum — lengkap dengan
                        riwayat perubahan.</p>
                </div>

                <div class="lp-feature-card lp-feature-card--green">
                    <div class="lp-feature-icon" style="background:#d1fae5;color:#059669">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <h3>Transaksi Stok Real-time</h3>
                    <p>Catat stok masuk dan keluar secara otomatis. Validasi stok mencegah pengurangan melebihi
                        ketersediaan.</p>
                </div>

                <div class="lp-feature-card lp-feature-card--purple">
                    <div class="lp-feature-icon" style="background:#f3e8ff;color:#7c3aed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3>Dashboard Analitik</h3>
                    <p>Lihat ringkasan total produk, nilai stok, produk di bawah minimum, dan transaksi terbaru setiap
                        kali login.</p>
                </div>

                <div class="lp-feature-card lp-feature-card--orange">
                    <div class="lp-feature-icon" style="background:#fff7ed;color:#ea580c">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3>Manajemen Supplier</h3>
                    <p>Simpan data supplier lengkap dan hubungkan ke setiap transaksi stok masuk untuk keterlacakan
                        penuh.</p>
                </div>

                <div class="lp-feature-card lp-feature-card--teal">
                    <div class="lp-feature-icon" style="background:#ccfbf1;color:#0d9488">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </div>
                    <h3>Export Excel & PDF</h3>
                    <p>Download laporan produk dan transaksi ke format Excel atau PDF kapan saja dengan satu klik.</p>
                </div>

                <div class="lp-feature-card lp-feature-card--rose">
                    <div class="lp-feature-icon" style="background:#fff1f2;color:#e11d48">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3>Role & Permission</h3>
                    <p>Admin memiliki akses penuh, Staff hanya bisa melihat dan menambah transaksi. Kontrol akses
                        berbasis peran.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="lp-section lp-section--gray">
        <div class="lp-container">
            <div class="lp-section-label">Cara Kerja</div>
            <h2 class="lp-section-title">Mulai dalam 3 langkah mudah</h2>
            <p class="lp-section-sub">Tidak perlu konfigurasi rumit. Langsung bisa dipakai.</p>

            <div class="lp-steps">
                <div class="lp-step">
                    <div class="lp-step-number">01</div>
                    <div class="lp-step-body">
                        <h3>Buat Akun & Login</h3>
                        <p>Daftar dengan email dan langsung masuk. Admin bisa mengelola akses tim dari halaman Pengguna.
                        </p>
                    </div>
                </div>
                <div class="lp-step-arrow">
                    <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="lp-step">
                    <div class="lp-step-number">02</div>
                    <div class="lp-step-body">
                        <h3>Input Data Produk</h3>
                        <p>Tambahkan kategori, supplier, lalu produk beserta foto, satuan, harga, dan stok awal.</p>
                    </div>
                </div>
                <div class="lp-step-arrow">
                    <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
                <div class="lp-step">
                    <div class="lp-step-number">03</div>
                    <div class="lp-step-body">
                        <h3>Catat & Pantau</h3>
                        <p>Rekam setiap transaksi stok, pantau dashboard real-time, dan ekspor laporan kapan dibutuhkan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Highlights / Mini Cards --}}
    <section class="lp-section">
        <div class="lp-container">
            <div class="lp-highlights">
                <div class="lp-highlight">
                    <div class="lp-highlight-icon">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <strong>Cepat & Ringan</strong>
                        <span>Dibangun di atas Laravel 12 + Tailwind CSS + Alpine.js</span>
                    </div>
                </div>
                <div class="lp-highlight">
                    <div class="lp-highlight-icon">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div>
                        <strong>Log Aktivitas</strong>
                        <span>Setiap perubahan data tercatat dengan detail lengkap</span>
                    </div>
                </div>
                <div class="lp-highlight">
                    <div class="lp-highlight-icon">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <strong>Foto Produk</strong>
                        <span>Upload dan tampilkan foto untuk setiap produk</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="lp-cta">
        <div class="lp-cta-blob"></div>
        <div class="lp-container lp-cta-inner">
            <h2>Siap mengoptimalkan inventaris Anda?</h2>
            <p>Mulai sekarang, tidak perlu kartu kredit. Langsung bisa dipakai tim Anda hari ini.</p>
            <div class="lp-cta-btns">
                @auth
                    <a href="{{ url('/dashboard') }}" class="lp-btn-hero-primary">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="lp-btn-cta-white">
                        Mulai Sekarang — Gratis
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('login') }}" class="lp-btn-cta-outline">Sudah punya akun? Masuk</a>
                @endauth
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="lp-footer">
        <div class="lp-container lp-footer-inner">
            <a href="/" class="landing-logo">
                <div class="landing-logo-box">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span>Inventaris</span>
            </a>
            <p class="lp-footer-copy">&copy; {{ date('Y') }} Manajemen Inventaris. Dibangun dengan Laravel.</p>
            <div class="lp-footer-links">
                <a href="{{ route('login') }}">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Daftar</a>
                @endif
            </div>
        </div>
    </footer>

    <script>
        // Subtle nav shadow on scroll
        const nav = document.getElementById('landing-nav');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('lp-nav-scrolled', window.scrollY > 20);
        });
    </script>

</body>

</html>
