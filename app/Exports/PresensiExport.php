<?php
namespace App\Exports;

use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PresensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $data;
    protected $judul;

    public function __construct($data, $judul = 'Rekap Presensi')
    {
        $this->data  = $data;
        $this->judul = $judul;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No', 'Tanggal', 'Nama Siswa', 'NISN', 'Kelas',
            'Mata Pelajaran', 'Guru', 'Jam Scan', 'Status'
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y'),
            $row->siswa->nama_lengkap ?? '-',
            $row->siswa->nisn ?? '-',
            $row->siswa->kelas->nama_kelas ?? '-',
            $row->jadwal->mata_pelajaran ?? '-',
            $row->jadwal->guru->nama_lengkap ?? '-',
            $row->jam_scan ?? '-',
            $row->status,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}