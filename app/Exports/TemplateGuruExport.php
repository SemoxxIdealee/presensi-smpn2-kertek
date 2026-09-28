<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateGuruExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            ['Budi Santoso', '198501012010011001', 'Matematika', '081234567890'],
            ['Siti Aminah',  '197803152005012002', 'Bahasa Indonesia', '082345678901'],
        ];
    }

    public function headings(): array
    {
        return ['nama_lengkap', 'nip', 'mata_pelajaran', 'no_hp'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}