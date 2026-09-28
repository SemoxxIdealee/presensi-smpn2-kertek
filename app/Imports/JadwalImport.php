<?php
namespace App\Imports;

use App\Models\JadwalPelajaran;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class JadwalImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public array $errors   = [];
    public int   $berhasil = 0;
    public int   $gagal    = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $noBaris = $index + 2;

            try {
                // Validasi kolom wajib
                if (empty($row['kelas'])) {
                    $this->errors[] = "Baris {$noBaris}: Kelas tidak boleh kosong!";
                    $this->gagal++;
                    continue;
                }

                if (empty($row['nama_guru'])) {
                    $this->errors[] = "Baris {$noBaris}: Nama guru tidak boleh kosong!";
                    $this->gagal++;
                    continue;
                }

                if (empty($row['mata_pelajaran'])) {
                    $this->errors[] = "Baris {$noBaris}: Mata pelajaran tidak boleh kosong!";
                    $this->gagal++;
                    continue;
                }

                if (empty($row['hari'])) {
                    $this->errors[] = "Baris {$noBaris}: Hari tidak boleh kosong!";
                    $this->gagal++;
                    continue;
                }

                if (empty($row['jam_mulai']) || empty($row['jam_selesai'])) {
                    $this->errors[] = "Baris {$noBaris}: Jam mulai dan jam selesai tidak boleh kosong!";
                    $this->gagal++;
                    continue;
                }

                // Cari kelas
                $kelas = Kelas::where('nama_kelas', trim($row['kelas']))->first();
                if (!$kelas) {
                    $this->errors[] = "Baris {$noBaris}: Kelas '{$row['kelas']}' tidak ditemukan!";
                    $this->gagal++;
                    continue;
                }

                // Cari guru
                $guru = Guru::where('nama_lengkap', trim($row['nama_guru']))->first();
                if (!$guru) {
                    $this->errors[] = "Baris {$noBaris}: Guru '{$row['nama_guru']}' tidak ditemukan!";
                    $this->gagal++;
                    continue;
                }

                // Validasi hari
                $hariValid = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                $hari      = ucfirst(strtolower(trim($row['hari'])));
                if (!in_array($hari, $hariValid)) {
                    $this->errors[] = "Baris {$noBaris}: Hari '{$row['hari']}' tidak valid! (Senin-Sabtu)";
                    $this->gagal++;
                    continue;
                }

                // Format jam
                $jamMulai   = date('H:i:s', strtotime($row['jam_mulai']));
                $jamSelesai = date('H:i:s', strtotime($row['jam_selesai']));

                JadwalPelajaran::create([
                    'kelas_id'       => $kelas->id,
                    'guru_id'        => $guru->id,
                    'mata_pelajaran' => trim($row['mata_pelajaran']),
                    'hari'           => $hari,
                    'jam_mulai'      => $jamMulai,
                    'jam_selesai'    => $jamSelesai,
                ]);

                $this->berhasil++;

            } catch (\Exception $e) {
                $this->errors[] = "Baris {$noBaris}: " . $e->getMessage();
                $this->gagal++;
            }
        }
    }
}