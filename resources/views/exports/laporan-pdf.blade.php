<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #fff;
        }

        .header {
            background: #4f46e5;
            color: #fff;
            padding: 20px 28px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 11px;
            opacity: 0.85;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 12px;
            margin-top: 20px;
        }

        .stats-grid {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            margin-bottom: 8px;
        }

        .stat-card {
            display: table-cell;
            width: 16.6%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            text-align: center;
            vertical-align: top;
        }

        .stat-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-value.green {
            color: #059669;
        }

        .stat-value.red {
            color: #dc2626;
        }

        .stat-value.purple {
            color: #7c3aed;
        }

        .stat-value.orange {
            color: #d97706;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead th {
            background: #f1f5f9;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            padding: 8px 10px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }

        tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 10px;
            color: #374151;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-success {
            background: #dcfce7;
            color: #059669;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
        }

        .badge-danger {
            background: #fee2e2;
            color: #dc2626;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 24px;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
        }

        .grid-2col {
            display: table;
            width: 100%;
            border-spacing: 10px;
            border-collapse: separate;
        }

        .col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Laporan Inventaris</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} s/d
            {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
            @if ($categoryName)
                &nbsp;|&nbsp; Kategori: {{ $categoryName }}
            @endif
            @if ($typeName)
                &nbsp;|&nbsp; Jenis: {{ $typeName }}
            @endif
        </p>
        <p style="margin-top:4px; opacity:0.75;">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div style="padding: 0 10px;">

        {{-- Summary Stats --}}
        <div class="section-title">Ringkasan Periode</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $totalTx }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Masuk</div>
                <div class="stat-value green">{{ $totalIn }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Keluar</div>
                <div class="stat-value red">{{ $totalOut }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Nilai Stok (Total)</div>
                <div class="stat-value purple" style="font-size:12px;">Rp
                    {{ number_format($totalStockValue, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Rendah</div>
                <div class="stat-value orange">{{ $lowStockCount }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Habis</div>
                <div class="stat-value red">{{ $emptyStockCount }}</div>
            </div>
        </div>

        <div class="grid-2col">
            <div class="col">
                {{-- Top 10 Products --}}
                <div class="section-title">Top 10 Produk (Pergerakan Stok)</div>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th class="text-center">Masuk</th>
                            <th class="text-center">Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $i => $tp)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $tp->product->nama_product ?? '-' }}</td>
                                <td class="text-center">{{ $tp->total_in }}</td>
                                <td class="text-center">{{ $tp->total_out }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center" style="color:#94a3b8; padding: 12px;">Tidak ada
                                    data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col">
                {{-- Category Breakdown --}}
                <div class="section-title">Breakdown Kategori</div>
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-center">Masuk</th>
                            <th class="text-center">Keluar</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categoryBreakdown as $cb)
                            <tr>
                                <td>{{ $cb->category->nama_category ?? '-' }}</td>
                                <td class="text-center">{{ $cb->total_in }}</td>
                                <td class="text-center">{{ $cb->total_out }}</td>
                                <td class="text-right" style="font-weight:600;">{{ $cb->total_in + $cb->total_out }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center" style="color:#94a3b8; padding: 12px;">Tidak ada
                                    data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Transaction List --}}
        <div class="section-title">Riwayat Transaksi Stok ({{ $transactions->count() }} data)</div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Jenis</th>
                    <th class="text-center">Qty</th>
                    <th>Supplier</th>
                    <th>Keterangan</th>
                    <th>Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                    <tr>
                        <td style="white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($tx->created_at)->format('d/m/Y H:i') }}</td>
                        <td style="font-weight:500;">{{ $tx->product->nama_product ?? '-' }}</td>
                        <td>
                            @if ($tx->type === 'in')
                                <span class="badge-success">Masuk</span>
                            @else
                                <span class="badge-danger">Keluar</span>
                            @endif
                        </td>
                        <td class="text-center" style="font-weight:600;">{{ $tx->quantity }}</td>
                        <td>{{ $tx->supplier->nama_supplier ?? '-' }}</td>
                        <td style="color:#64748b;">{{ Str::limit($tx->notes, 30) ?? '-' }}</td>
                        <td style="color:#64748b;">{{ $tx->user->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="color:#94a3b8; padding: 16px;">Tidak ada transaksi
                            dalam periode ini</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="footer">
        {{ config('app.name') }} &mdash; Laporan Inventaris &mdash; {{ now()->format('d/m/Y H:i') }}
    </div>

</body>

</html>
