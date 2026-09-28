<?php
namespace App\Imports;

use App\Models\Guru;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class GuruImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
                if (empty($row['nama_lengkap'])) {
                    $this->errors[] = "Baris {$noBaris}: Nama lengkap tidak boleh kosong!";
                    $this->gagal++;
                    continue;
                }

                if (empty($row['mata_pelajaran'])) {
                    $this->errors[] = "Baris {$noBaris}: Mata pelajaran tidak boleh kosong!";
                    $this->gagal++;
                    continue;
                }

                // Cek NIP duplikat
                if (!empty($row['nip']) && Guru::where('nip', trim($row['nip']))->exists()) {
                    $this->errors[] = "Baris {$noBaris}: NIP '{$row['nip']}' sudah terdaftar!";
                    $this->gagal++;
                    continue;
                }

                Guru::create([
                    'nama_lengkap'   => trim($row['nama_lengkap']),
                    'nip'            => !empty($row['nip']) ? trim($row['nip']) : null,
                    'mata_pelajaran' => trim($row['mata_pelajaran']),
                    'no_hp'          => !empty($row['no_hp']) ? trim($row['no_hp']) : null,
                ]);

                $this->berhasil++;

            } catch (\Exception $e) {
                $this->errors[] = "Baris {$noBaris}: " . $e->getMessage();
                $this->gagal++;
            }
        }
    }
}