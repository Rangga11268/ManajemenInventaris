# Manajemen Inventaris

Sistem Informasi Manajemen Inventaris berbasis **Laravel 12** untuk pengelolaan stok barang, transaksi keluar/masuk, *stock opname*, cetak barcode, dan ekspor laporan Excel/PDF.

## Fitur Utama

- **Master Data:** Manajemen Kategori, Supplier, dan Produk.
- **Transaksi Stok:** Pencatatan stok masuk dan keluar (`/stockTransaction`).
- **Stock Opname:** Audit stok berkala lengkap dengan *soft delete* & *restore* (khusus role `admin`).
- **Cetak Barcode:** Generate dan cetak label barcode produk (`/product/{product}/print-barcode`) menggunakan `milon/barcode`.
- **Import & Laporan:** Import data produk massal via Excel (`maatwebsite/excel`), serta laporan PDF (`barryvdh/laravel-dompdf`).
- **Role & Permission:** Autentikasi Laravel Breeze dan manajemen hak akses berbasis role (`spatie/laravel-permission`).

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Auth & RBAC:** Laravel Breeze, Spatie Laravel Permission
- **Reporting & Utilities:** `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `milon/barcode`

## Instalasi Lokal

```bash
git clone https://github.com/Rangga11268/ManajemenInventaris.git
cd ManajemenInventaris
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```
