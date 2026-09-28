<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateSiswaExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            ['Ahmad Fauzi', '1234567890', '001', 'VII A', 'L'],
            ['Siti Rahma', '0987654321', '002', 'VII A', 'P'],
        ];
    }

    public function headings(): array
    {
        return ['nama_lengkap', 'nisn', 'nis', 'kelas', 'jenis_kelamin'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}