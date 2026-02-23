<x-mail::message>
    # Peringatan Stok Rendah

    Halo Admin,

    Sistem mendeteksi bahwa stok untuk produk **{{ $product->nama_product }}** telah mencapai atau berada di bawah batas
    minimum.

    **Detail Produk:**
    - **SKU:** {{ $product->sku }}
    - **Kategori:** {{ $product->category->nama_category ?? '-' }}
    - **Stok Saat Ini:** {{ $product->quantity }} {{ $product->unit }}
    - **Batas Minimum:** {{ $product->min_stock }} {{ $product->unit }}

    Mohon segera lakukan restock (pembelian ke supplier) untuk menghindari kehabisan barang.

    <x-mail::button :url="route('product.show', $product->id)">
        Lihat Detail Produk
    </x-mail::button>

    Terima kasih,<br>
    Sistem {{ config('app.name') }}
</x-mail::message>
