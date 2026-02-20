<?php

namespace App\Exports;

use App\Models\StockTransaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class StockTransactionExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = StockTransaction::with(['product', 'supplier', 'user'])
            ->latest();

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->whereHas('product', fn($q) => $q->where('nama_product', 'like', "%{$search}%"))
                ->orWhereHas('supplier', fn($q) => $q->where('nama_supplier', 'like', "%{$search}%"));
        }

        if (!empty($this->filters['type'])) {
            $query->where('type', $this->filters['type']);
        }

        if (!empty($this->filters['date_from'])) {
            $query->whereDate('created_at', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->whereDate('created_at', '<=', $this->filters['date_to']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Tipe',
            'Produk',
            'SKU',
            'Supplier',
            'Jumlah',
            'Catatan',
            'Dicatat Oleh',
        ];
    }

    public function map($tx): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $tx->created_at->format('d/m/Y H:i'),
            $tx->type === 'in' ? 'Barang Masuk' : 'Barang Keluar',
            $tx->product?->nama_product ?? '-',
            $tx->product?->sku ?? '-',
            $tx->supplier?->nama_supplier ?? '-',
            $tx->quantity,
            $tx->notes ?? '-',
            $tx->user?->name ?? '-',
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
