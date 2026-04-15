<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class ItemsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithCustomStartCell
{
    private $rowNumber = 0;

    public function collection()
    {
        // Mengambil data item beserta relasi kategorinya
        return Item::with('category')->get();
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return [
            'No',
            'ID',
            'Nama Barang',
            'Kategori',
            'Total Stok',
            'Rusak/Repair',
            'Dipinjam',
            'Tersedia',
            'Tanggal & Jam Update' // Menunjukkan kapan data terakhir diubah
        ];
    }

public function map($item): array
{
    $this->rowNumber++;

    return [
        $this->rowNumber,
        $item->id,
        $item->nama,
        $item->category->nama_kategori ?? 'Tanpa Kategori',
        $item->total,
        $item->repair,
        $item->lending,
        ($item->total - $item->repair - $item->lending),
        \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y H:i:s'),
    ];
}


    public function styles(Worksheet $sheet)
    {
        // Judul Laporan di baris 1
        $sheet->setCellValue('A1', 'LAPORAN DATA INVENTARIS BARANG');
        $sheet->mergeCells('A1:I1');

        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true]], // Header tabel
        ];
    }
}
