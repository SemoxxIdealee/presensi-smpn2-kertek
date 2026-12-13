<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public array $errors   = [];
    public int   $berhasil = 0;
    public int   $gagal    = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $noBaris = $index + 2;

            try {
                $kelas = Kelas::where('nama_kelas', trim($row['kelas'] ?? ''))->first();
                if (!$kelas) {
                    $this->errors[] = "Baris {$noBaris}: Kelas '" . ($row['kelas'] ?? '') . "' tidak ditemukan!";
                    $this->gagal++;
                    continue;
                }

                $nisn = trim((string) ($row['nisn'] ?? ''));
                if ($nisn === '' || Siswa::where('nisn', $nisn)->exists()) {
                    $this->errors[] = "Baris {$noBaris}: NISN '{$nisn}' kosong atau sudah terdaftar!";
                    $this->gagal++;
                    continue;
                }

                $jk = strtoupper(trim($row['jenis_kelamin'] ?? ''));
                if (!in_array($jk, ['L', 'P'])) {
                    $this->errors[] = "Baris {$noBaris}: Jenis kelamin harus L atau P!";
                    $this->gagal++;
                    continue;
                }

                Siswa::create([
                    'nama_lengkap'  => trim($row['nama_lengkap']),
                    'nisn'          => $nisn,
                    'nis'           => !empty($row['nis']) ? trim((string) $row['nis']) : null,
                    'kelas_id'      => $kelas->id,
                    'jenis_kelamin' => $jk,
                ]);

                $this->berhasil++;
            } catch (\Exception $e) {
                $this->errors[] = "Baris {$noBaris}: " . $e->getMessage();
                $this->gagal++;
            }
        }
    }
}