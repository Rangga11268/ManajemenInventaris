<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProductExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Product::with('category')->orderBy('id')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'SKU',
            'Nama Produk',
            'Kategori',
            'Satuan',
            'Harga',
            'Stok',
            'Min Stok',
            'Status Stok',
            'Deskripsi',
        ];
    }

    public function map($product): array
    {
        static $no = 0;
        $no++;

        $stockStatus = $product->quantity <= 0
            ? 'Habis'
            : ($product->quantity <= $product->min_stock ? 'Stok Rendah' : 'Aman');

        return [
            $no,
            $product->sku,
            $product->nama_product,
            $product->category?->nama_category ?? '-',
            $product->unit ?? 'pcs',
            'Rp ' . number_format($product->price, 0, ',', '.'),
            $product->quantity,
            $product->min_stock,
            $stockStatus,
            $product->description ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4F46E5']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }
}
