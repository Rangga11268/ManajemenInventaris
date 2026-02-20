<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        .header {
            background: #4f46e5;
            color: white;
            padding: 16px 24px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 16px;
            font-weight: 700;
        }

        .header p {
            font-size: 10px;
            opacity: 0.8;
            margin-top: 2px;
        }

        .meta {
            display: flex;
            justify-content: space-between;
            padding: 0 24px 12px;
            color: #64748b;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }

        th {
            background: #f1f5f9;
            padding: 8px 10px;
            text-align: left;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:nth-child(even) td {
            background: #fafafa;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 8.5px;
            font-weight: 600;
        }

        .badge-ok {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-low {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-empty {
            background: #fee2e2;
            color: #991b1b;
        }

        .footer {
            text-align: center;
            margin-top: 16px;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Daftar Produk</h1>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
    <div class="meta">
        <span>Total Produk: <strong>{{ $products->count() }}</strong></span>
        <span>Total Nilai Stok: <strong>Rp
                {{ number_format($products->sum(fn($p) => $p->quantity * $p->buy_price), 0, ',', '.') }}</strong></span>
    </div>
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">SKU</th>
                <th width="22%">Nama Produk</th>
                <th width="12%">Kategori</th>
                <th width="11%">Harga Beli</th>
                <th width="11%">Harga Jual</th>
                <th width="8%" style="text-align:center">Stok</th>
                <th width="8%" style="text-align:center">Min Stok</th>
                <th width="14%" style="text-align:center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $i => $product)
                @php
                    $status =
                        $product->quantity <= 0
                            ? ['label' => 'Habis', 'class' => 'badge-empty']
                            : ($product->quantity <= $product->min_stock
                                ? ['label' => 'Stok Rendah', 'class' => 'badge-low']
                                : ['label' => 'Aman', 'class' => 'badge-ok']);
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->nama_product }}</td>
                    <td>{{ $product->category?->nama_category ?? '-' }}</td>
                    <td>Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                    <td style="text-align:center">{{ $product->quantity }}</td>
                    <td style="text-align:center">{{ $product->min_stock }}</td>
                    <td style="text-align:center"><span
                            class="badge {{ $status['class'] }}">{{ $status['label'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Dokumen ini digenerate otomatis oleh Sistem Manajemen Inventaris &mdash;
        {{ now()->format('d F Y') }}</div>
</body>

</html>
