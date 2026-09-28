<?php
namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class SiswaImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public array $errors  = [];
    public int   $berhasil = 0;
    public int   $gagal    = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $noBaris = $index + 2; // +2 karena baris 1 = header

            try {
                // Cari kelas
                $kelas = Kelas::where('nama_kelas', trim($row['kelas']))->first();

                if (!$kelas) {
                    $this->errors[] = "Baris {$noBaris}: Kelas '{$row['kelas']}' tidak ditemukan!";
                    $this->gagal++;
                    continue;
                }

                // Cek NISN sudah ada
                if (Siswa::where('nisn', trim($row['nisn']))->exists()) {
                    $this->errors[] = "Baris {$noBaris}: NISN '{$row['nisn']}' sudah terdaftar!";
                    $this->gagal++;
                    continue;
                }

                // Validasi jenis kelamin
                $jk = strtoupper(trim($row['jenis_kelamin']));
                if (!in_array($jk, ['L', 'P'])) {
                    $this->errors[] = "Baris {$noBaris}: Jenis kelamin harus L atau P!";
                    $this->gagal++;
                    continue;
                }

                // Simpan siswa
                $siswa = Siswa::create([
                    'nama_lengkap'  => trim($row['nama_lengkap']),
                    'nisn'          => trim($row['nisn']),
                    'nis'           => isset($row['nis']) ? trim($row['nis']) : null,
                    'kelas_id'      => $kelas->id,
                    'jenis_kelamin' => $jk,
                ]);

                // Generate QR Code
                $qrFilename = 'qrcodes/siswa_' . $siswa->id . '.png';
                $result = Builder::create()
                    ->writer(new PngWriter())
                    ->data($siswa->nisn)
                    ->encoding(new Encoding('UTF-8'))
                    ->size(300)
                    ->margin(10)
                    ->build();
                Storage::disk('public')->put($qrFilename, $result->getString());
                $siswa->update(['qr_code' => $qrFilename]);

                $this->berhasil++;

            } catch (\Exception $e) {
                $this->errors[] = "Baris {$noBaris}: " . $e->getMessage();
                $this->gagal++;
            }
        }
    }
}