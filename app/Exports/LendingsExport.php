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

    // Mengambil created_at, pindah ke WIB
    $tglPinjam = $lending->created_at
        ? $lending->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i:s')
        : '-';

    // Karena sudah di-cast di model, returned_at sekarang adalah objek Carbon
    if ($lending->returned_at) {
        $tglKembali = $lending->returned_at->setTimezone('Asia/Jakarta')->format('d M Y H:i:s');
    } else {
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
