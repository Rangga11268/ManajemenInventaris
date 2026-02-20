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
            margin-bottom: 16px;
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
            gap: 24px;
            padding: 0 24px 12px;
            color: #64748b;
            font-size: 9px;
            flex-wrap: wrap;
        }

        .meta span {
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 4px;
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
            font-weight: 700;
        }

        .badge-in {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-out {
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
        <h1>Laporan Transaksi Stok</h1>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
    <div class="meta">
        @if (!empty($filters['date_from']) || !empty($filters['date_to']))
            <span>Periode: {{ $filters['date_from'] ?? '...' }} s/d {{ $filters['date_to'] ?? '...' }}</span>
        @endif
        @if (!empty($filters['type']))
            <span>Tipe: {{ $filters['type'] === 'in' ? 'Barang Masuk' : 'Barang Keluar' }}</span>
        @endif
        <span>Total Transaksi: <strong>{{ $transactions->count() }}</strong></span>
        <span>Total Masuk: <strong>{{ $transactions->where('type', 'in')->sum('quantity') }}</strong></span>
        <span>Total Keluar: <strong>{{ $transactions->where('type', 'out')->sum('quantity') }}</strong></span>
    </div>
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="13%">Tanggal</th>
                <th width="9%" style="text-align:center">Tipe</th>
                <th width="24%">Produk</th>
                <th width="10%">SKU</th>
                <th width="16%">Supplier</th>
                <th width="8%" style="text-align:center">Jumlah</th>
                <th width="16%">Dicatat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $i => $tx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                    <td style="text-align:center">
                        <span class="badge {{ $tx->type === 'in' ? 'badge-in' : 'badge-out' }}">
                            {{ $tx->type === 'in' ? 'Masuk' : 'Keluar' }}
                        </span>
                    </td>
                    <td>{{ $tx->product?->nama_product ?? '-' }}</td>
                    <td>{{ $tx->product?->sku ?? '-' }}</td>
                    <td>{{ $tx->supplier?->nama_supplier ?? '-' }}</td>
                    <td style="text-align:center">{{ $tx->quantity }}</td>
                    <td>{{ $tx->user?->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Dokumen ini digenerate otomatis oleh Sistem Manajemen Inventaris &mdash;
        {{ now()->format('d F Y') }}</div>
</body>

</html>
