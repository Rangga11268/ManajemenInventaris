<?php

namespace App\Exports;

use App\Models\Product;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $category = Category::where('nama_category', $row['kategori'])->first();
        return new Product([
            'sku'          => $row['sku'],
            'nama_product' => $row['nama_produk'],
            'category_id'  => $category ? $category->id : null,
            'unit'         => $row['satuan'] ?? 'pcs',
            'price'        => preg_replace('/[^0-9]/', '', $row['harga']),
            'quantity'     => $row['stok'],
            'min_stock'    => $row['min_stok'] ?? 10,
            'description'  => $row['deskripsi'] ?? null,
        ]);
    }
}
