<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class LendingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithCustomStartCell
{
    private $rowNumber = 0;

    public function collection()
    {
        return Lending::with(['item', 'user'])->get();
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return [
            'No',
            'Item',
            'Total',
            'Nama Peminjam',
            'Catatan',
            'Tgl & Jam Pinjam', // Sesuai waktu input pinjam
            'Tgl & Jam Kembali', // Real-time jika belum kembali
            'Operator'
        ];
    }

public function map($lending): array
{
    $this->rowNumber++;

    // 1. TANGGAL PINJAM:
    // Kita kasih tahu Carbon: "Waktu di DB itu UTC, tolong tampilin sebagai Asia/Jakarta"
    $tglPinjam = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $lending->created_at, 'UTC')
        ->setTimezone('Asia/Jakarta')
        ->format('d M Y H:i:s');

    // 2. TANGGAL KEMBALI:
    if ($lending->returned_at) {
        // Sama kayak di atas, paksa konversi dari UTC ke Jakarta
        $tglKembali = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $lending->returned_at, 'UTC')
            ->setTimezone('Asia/Jakarta')
            ->format('d M Y H:i:s');
    } else {
        // Kalau belum balik, ambil jam sekarang (WIB)
        $tglKembali = 'Belum Kembali';
    }

    return [
        $this->rowNumber,
        $lending->item->nama ?? '-',
        $lending->total,
        $lending->name,
        $lending->notes,
        $tglPinjam,
        $tglKembali,
        $lending->user->nama ?? 'system',
    ];
}




public function styles(Worksheet $sheet)
    {
        $sheet->setCellValue('A1', 'LAPORAN RIWAYAT PEMINJAMAN');
        $sheet->mergeCells('A1:H1');

        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true]],
        ];
    }
}
