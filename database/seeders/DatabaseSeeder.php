<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Roles ──────────────────────────────────────
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        // ── Users ──────────────────────────────────────
        $admin = User::create([
            'name'              => 'Administrator',
            'email'             => 'admin@inventaris.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $staff = User::create([
            'name'              => 'Staff Gudang',
            'email'             => 'staff@inventaris.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
        ]);
        $staff->assignRole('staff');

        // ── Categories ─────────────────────────────────
        $categories = collect([
            ['nama_category' => 'Elektronik',        'description' => 'Perangkat elektronik dan komponen'],
            ['nama_category' => 'Alat Tulis Kantor', 'description' => 'Perlengkapan tulis dan kantor'],
            ['nama_category' => 'Furniture',         'description' => 'Meja, kursi, dan perabot kantor'],
            ['nama_category' => 'Perlengkapan IT',   'description' => 'Komputer, printer, dan aksesoris IT'],
            ['nama_category' => 'Kebersihan',        'description' => 'Alat dan bahan kebersihan'],
        ])->map(fn($data) => Category::create($data));

        // ── Suppliers ──────────────────────────────────
        $suppliers = collect([
            ['nama_supplier' => 'PT Sumber Jaya Abadi',   'contact_person' => 'Budi Santoso',   'phone_number' => '021-5551234', 'address' => 'Jl. Industri No. 45, Jakarta Utara'],
            ['nama_supplier' => 'CV Mitra Teknologi',     'contact_person' => 'Sari Dewi',      'phone_number' => '021-5559876', 'address' => 'Jl. Raya Bogor Km 30, Depok'],
            ['nama_supplier' => 'UD Berkah Stationery',   'contact_person' => 'Hendra Wijaya',  'phone_number' => '022-7654321', 'address' => 'Jl. Cihampelas No. 12, Bandung'],
            ['nama_supplier' => 'PT Mega Furniture',      'contact_person' => 'Rina Putri',     'phone_number' => '031-8887654', 'address' => 'Jl. Rungkut Industri No. 8, Surabaya'],
            ['nama_supplier' => 'CV Bersih Cemerlang',    'contact_person' => 'Ahmad Fauzi',    'phone_number' => '021-4443210', 'address' => 'Jl. Daan Mogot No. 100, Tangerang'],
            ['nama_supplier' => 'PT Digital Nusantara',   'contact_person' => 'Dian Kusuma',    'phone_number' => '021-7776543', 'address' => 'Jl. Sudirman Kav. 52, Jakarta Selatan'],
            ['nama_supplier' => 'CV Kreasi Mandiri',      'contact_person' => 'Eko Prasetyo',   'phone_number' => '024-3332109', 'address' => 'Jl. Pemuda No. 67, Semarang'],
            ['nama_supplier' => 'PT Indo Supply Chain',   'contact_person' => 'Lisa Anggraini', 'phone_number' => '021-8889012', 'address' => 'Jl. Gatot Subroto No. 22, Jakarta Selatan'],
            ['nama_supplier' => 'UD Makmur Sejahtera',    'contact_person' => 'Rudi Hartono',   'phone_number' => '0341-556677', 'address' => 'Jl. Ijen No. 15, Malang'],
            ['nama_supplier' => 'CV Aneka Perlengkapan',  'contact_person' => 'Nina Sari',      'phone_number' => '0274-889900', 'address' => 'Jl. Malioboro No. 33, Yogyakarta'],
        ])->map(fn($data) => Supplier::create($data));

        // ── Products ───────────────────────────────────
        $productsData = [
            // Elektronik
            ['nama_product' => 'Monitor LED 24"',        'sku' => 'ELK-001', 'description' => 'Monitor LED Full HD 24 inch',            'price' => 2500000, 'quantity' => 25, 'category_id' => $categories[0]->id, 'min_stock' => 5],
            ['nama_product' => 'Keyboard Mechanical',    'sku' => 'ELK-002', 'description' => 'Keyboard mechanical RGB',                'price' => 750000,  'quantity' => 40, 'category_id' => $categories[0]->id, 'min_stock' => 10],
            ['nama_product' => 'Mouse Wireless',         'sku' => 'ELK-003', 'description' => 'Mouse wireless ergonomis',               'price' => 350000,  'quantity' => 60, 'category_id' => $categories[0]->id, 'min_stock' => 15],
            ['nama_product' => 'Webcam HD 1080p',        'sku' => 'ELK-004', 'description' => 'Webcam Full HD untuk meeting',            'price' => 900000,  'quantity' => 8,  'category_id' => $categories[0]->id, 'min_stock' => 5],
            ['nama_product' => 'Speaker Portable',       'sku' => 'ELK-005', 'description' => 'Speaker bluetooth portable',             'price' => 450000,  'quantity' => 15, 'category_id' => $categories[0]->id, 'min_stock' => 5],
            ['nama_product' => 'Power Bank 20000mAh',    'sku' => 'ELK-006', 'description' => 'Power bank kapasitas besar',             'price' => 280000,  'quantity' => 3,  'category_id' => $categories[0]->id, 'min_stock' => 10],

            // ATK
            ['nama_product' => 'Kertas HVS A4 70gr',    'sku' => 'ATK-001', 'description' => 'Kertas HVS A4 70 gram 1 rim',            'price' => 55000,   'quantity' => 100, 'category_id' => $categories[1]->id, 'min_stock' => 20],
            ['nama_product' => 'Pulpen Hitam (Pak)',     'sku' => 'ATK-002', 'description' => 'Pulpen hitam isi 12 pcs',                 'price' => 36000,   'quantity' => 50,  'category_id' => $categories[1]->id, 'min_stock' => 10],
            ['nama_product' => 'Binder Clip Set',        'sku' => 'ATK-003', 'description' => 'Set binder clip berbagai ukuran',         'price' => 25000,   'quantity' => 5,   'category_id' => $categories[1]->id, 'min_stock' => 10],
            ['nama_product' => 'Amplop Coklat A4',       'sku' => 'ATK-004', 'description' => 'Amplop coklat ukuran A4 isi 50',         'price' => 45000,   'quantity' => 30,  'category_id' => $categories[1]->id, 'min_stock' => 10],
            ['nama_product' => 'Stapler Heavy Duty',     'sku' => 'ATK-005', 'description' => 'Stapler heavy duty kapasitas 100 lembar', 'price' => 185000,  'quantity' => 12,  'category_id' => $categories[1]->id, 'min_stock' => 3],

            // Furniture
            ['nama_product' => 'Kursi Kantor Ergonomis', 'sku' => 'FRN-001', 'description' => 'Kursi kantor dengan sandaran mesh',      'price' => 1800000, 'quantity' => 10,  'category_id' => $categories[2]->id, 'min_stock' => 3],
            ['nama_product' => 'Meja Kerja 120cm',       'sku' => 'FRN-002', 'description' => 'Meja kerja ukuran 120x60cm',             'price' => 1200000, 'quantity' => 7,   'category_id' => $categories[2]->id, 'min_stock' => 2],
            ['nama_product' => 'Rak Buku 5 Tingkat',     'sku' => 'FRN-003', 'description' => 'Rak buku kayu 5 tingkat',                'price' => 650000,  'quantity' => 4,   'category_id' => $categories[2]->id, 'min_stock' => 2],
            ['nama_product' => 'Filing Cabinet 4 Laci',  'sku' => 'FRN-004', 'description' => 'Filing cabinet besi 4 laci',             'price' => 2200000, 'quantity' => 6,   'category_id' => $categories[2]->id, 'min_stock' => 2],

            // IT
            ['nama_product' => 'Laptop Core i5',         'sku' => 'IT-001',  'description' => 'Laptop Intel Core i5 RAM 8GB SSD 256GB', 'price' => 8500000, 'quantity' => 12,  'category_id' => $categories[3]->id, 'min_stock' => 3],
            ['nama_product' => 'Printer Multifungsi',    'sku' => 'IT-002',  'description' => 'Printer scan copy A4 wireless',          'price' => 3200000, 'quantity' => 5,   'category_id' => $categories[3]->id, 'min_stock' => 2],
            ['nama_product' => 'Tinta Printer Black',    'sku' => 'IT-003',  'description' => 'Tinta printer hitam original',            'price' => 120000,  'quantity' => 20,  'category_id' => $categories[3]->id, 'min_stock' => 5],
            ['nama_product' => 'Kabel LAN Cat6 (100m)',  'sku' => 'IT-004',  'description' => 'Kabel LAN Cat6 UTP isi 100 meter',       'price' => 450000,  'quantity' => 8,   'category_id' => $categories[3]->id, 'min_stock' => 2],
            ['nama_product' => 'USB Flash Drive 32GB',   'sku' => 'IT-005',  'description' => 'USB flash drive 32GB USB 3.0',           'price' => 85000,   'quantity' => 2,   'category_id' => $categories[3]->id, 'min_stock' => 10],
            ['nama_product' => 'Router WiFi',            'sku' => 'IT-006',  'description' => 'Router WiFi dual band AC1200',           'price' => 550000,  'quantity' => 6,   'category_id' => $categories[3]->id, 'min_stock' => 2],

            // Kebersihan
            ['nama_product' => 'Sabun Cuci Tangan 5L',  'sku' => 'KBR-001', 'description' => 'Sabun cuci tangan cair 5 liter',         'price' => 85000,   'quantity' => 15,  'category_id' => $categories[4]->id, 'min_stock' => 5],
            ['nama_product' => 'Pel Lantai Microfiber', 'sku' => 'KBR-002', 'description' => 'Pel lantai dengan kain microfiber',       'price' => 75000,   'quantity' => 10,  'category_id' => $categories[4]->id, 'min_stock' => 3],
            ['nama_product' => 'Tempat Sampah 50L',      'sku' => 'KBR-003', 'description' => 'Tempat sampah tutup ayun 50 liter',      'price' => 120000,  'quantity' => 0,   'category_id' => $categories[4]->id, 'min_stock' => 3],
            ['nama_product' => 'Cairan Pembersih Lantai', 'sku' => 'KBR-004', 'description' => 'Pembersih lantai wangi 4 liter',         'price' => 48000,   'quantity' => 20,  'category_id' => $categories[4]->id, 'min_stock' => 5],
            ['nama_product' => 'Tisu Toilet (Karton)',   'sku' => 'KBR-005', 'description' => 'Tisu toilet isi 1 karton (48 roll)',      'price' => 165000,  'quantity' => 9,   'category_id' => $categories[4]->id, 'min_stock' => 3],
        ];

        $products = collect($productsData)->map(fn($data) => Product::create($data));

        // ── Stock Transactions ─────────────────────────
        $transactions = [
            // Initial stock in
            ['product_id' => $products[0]->id, 'user_id' => $admin->id, 'supplier_id' => $suppliers[0]->id, 'type' => 'in',  'quantity' => 25, 'notes' => 'Stok awal monitor'],
            ['product_id' => $products[1]->id, 'user_id' => $admin->id, 'supplier_id' => $suppliers[0]->id, 'type' => 'in',  'quantity' => 40, 'notes' => 'Stok awal keyboard'],
            ['product_id' => $products[6]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[2]->id, 'type' => 'in',  'quantity' => 100, 'notes' => 'Pengadaan kertas HVS Q1'],
            ['product_id' => $products[15]->id, 'user_id' => $admin->id, 'supplier_id' => $suppliers[5]->id, 'type' => 'in',  'quantity' => 12, 'notes' => 'Pembelian laptop kantor'],
            ['product_id' => $products[11]->id, 'user_id' => $admin->id, 'supplier_id' => $suppliers[3]->id, 'type' => 'in',  'quantity' => 10, 'notes' => 'Pembelian kursi kantor'],

            // Stock out
            ['product_id' => $products[0]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[0]->id, 'type' => 'out', 'quantity' => 5,  'notes' => 'Distribusi ke divisi marketing'],
            ['product_id' => $products[6]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[2]->id, 'type' => 'out', 'quantity' => 10, 'notes' => 'Pemakaian kertas bulan ini'],
            ['product_id' => $products[15]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[5]->id, 'type' => 'out', 'quantity' => 3,  'notes' => 'Laptop untuk karyawan baru'],
            ['product_id' => $products[7]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[2]->id, 'type' => 'out', 'quantity' => 5,  'notes' => 'Distribusi pulpen ke tiap divisi'],

            // More recent
            ['product_id' => $products[2]->id, 'user_id' => $admin->id, 'supplier_id' => $suppliers[0]->id, 'type' => 'in',  'quantity' => 20, 'notes' => 'Tambahan stok mouse wireless'],
            ['product_id' => $products[16]->id, 'user_id' => $admin->id, 'supplier_id' => $suppliers[5]->id, 'type' => 'in',  'quantity' => 5,  'notes' => 'Pembelian printer baru'],
            ['product_id' => $products[21]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[4]->id, 'type' => 'in',  'quantity' => 15, 'notes' => 'Pengadaan sabun cuci tangan'],
            ['product_id' => $products[3]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[0]->id, 'type' => 'out', 'quantity' => 2,  'notes' => 'Webcam untuk ruang meeting'],
            ['product_id' => $products[12]->id, 'user_id' => $admin->id, 'supplier_id' => $suppliers[3]->id, 'type' => 'out', 'quantity' => 2,  'notes' => 'Meja kerja untuk ruang baru'],
            ['product_id' => $products[17]->id, 'user_id' => $staff->id, 'supplier_id' => $suppliers[5]->id, 'type' => 'out', 'quantity' => 8,  'notes' => 'Penggantian tinta printer'],
        ];

        foreach ($transactions as $i => $data) {
            $data['created_at'] = now()->subDays(15 - $i)->addHours(rand(8, 17));
            $data['updated_at'] = $data['created_at'];
            StockTransaction::create($data);
        }
    }
}
