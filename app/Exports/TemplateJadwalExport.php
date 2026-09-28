<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateJadwalExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            ['VII A', 'Budi Santoso', 'Matematika', 'Senin', '07:00', '08:30'],
            ['VII A', 'Siti Aminah', 'Bahasa Indonesia', 'Senin', '08:30', '10:00'],
            ['VIII B', 'Budi Santoso', 'Matematika', 'Selasa', '07:00', '08:30'],
        ];
    }

    public function headings(): array
    {
        return ['kelas', 'nama_guru', 'mata_pelajaran', 'hari', 'jam_mulai', 'jam_selesai'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}