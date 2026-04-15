<?php

namespace App\Exports;

use App\Models\Account;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class AccountssExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithCustomStartCell
{
    private $rowNumber = 0;

    public function collection()
    {
        return Account::all();
    }

    // Menentukan sel mana data dimulai (karena baris 1 & 2 untuk judul)
    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return [
            'No',
            'ID Database',
            'Nama Lengkap',
            'Email',
            'Role',
            'Password Default (Estimasi)',
        ];
    }

    public function map($account): array
    {
        $this->rowNumber++;
        $passwordDefault = substr($account->email, 0, 4) . $account->id;

        return [
            $this->rowNumber, // Nomor urut
            $account->id,
            $account->nama,
            $account->email,
            $account->role == 1 ? 'Admin' : 'Operator',
            $passwordDefault,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Menambahkan Judul di Baris 1
        $sheet->setCellValue('A1', 'LAPORAN DATA AKUN PENGGUNA');
        $sheet->mergeCells('A1:F1');


        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true]],
        ];
    }
}
