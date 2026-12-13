# Sistem Presensi Digital Berbasis Face ID — SMPN 2 Kertek

Aplikasi web untuk mencatat kehadiran siswa SMPN 2 Kertek menggunakan **pengenalan wajah (Face ID)**. Siswa cukup melakukan **satu kali scan wajah per hari**. Data kehadiran tersimpan otomatis dan dapat direkap per bulan, semester, atau tahun, lalu diunduh dalam format Excel atau PDF.

Proyek ini dikembangkan sebagai bagian dari **Kerja Praktik (KP)** Program Studi Teknik Informatika.

**Teknologi utama:** Laravel 12 · PHP 8.2 · MySQL · Bootstrap 5.3 · face-api.js

---

## Daftar Isi

1. [Latar Belakang](#latar-belakang)
2. [Fitur](#fitur)
3. [Peran Pengguna](#peran-pengguna)
4. [Teknologi](#teknologi)
5. [Cara Kerja Face ID](#cara-kerja-face-id)
6. [Instalasi Lokal](#instalasi-lokal)
7. [Model Face ID (Wajib)](#model-face-id-wajib)
8. [Akun Awal](#akun-awal)
9. [Alur Penggunaan](#alur-penggunaan)
10. [Format File Import Excel](#format-file-import-excel)
11. [Struktur Database](#struktur-database)
12. [Struktur Folder](#struktur-folder)
13. [Pengembang](#pengembang)

---

## Latar Belakang

Presensi manual (memanggil nama atau tanda tangan) memakan waktu, mudah dititipkan, dan rekapnya harus dihitung ulang secara manual. Sistem ini menggantinya dengan presensi berbasis wajah yang tercatat langsung ke database, sehingga rekap kehadiran tersedia kapan saja tanpa perhitungan manual.

---

## Fitur

### Presensi

- **Presensi harian dengan Face ID**: satu kali scan wajah per siswa per hari, cukup dengan satu perangkat berkamera (HP, laptop, atau tablet).
- **Input manual**: status Hadir, Izin, Sakit, atau Alpha beserta keterangan alasan. Berguna untuk siswa yang tidak masuk, atau sebagai cadangan kalau wajah gagal dikenali.
- **Daftar siswa yang belum presensi** per kelas, ditampilkan langsung di halaman presensi.
- **Tutup presensi hari ini**: walikelas dapat menandai siswa yang belum tercatat sebagai **Alpha** sekaligus, sehingga persentase kehadiran tidak menyesatkan.
- **Mencegah presensi ganda**: satu siswa hanya tercatat satu kali per hari.

### Rekap dan Laporan

- Rekap per **bulan**, **semester** (Ganjil: Juli–Desember, Genap: Januari–Juni), dan **tahun**.
- **Unduh Excel (.xlsx) dan PDF** untuk guru dan walikelas.
- **Rekap per siswa** untuk walikelas, lengkap dengan persentase kehadiran. Siswa dengan kehadiran di bawah 75% ditandai.
- **Detail riwayat** kehadiran satu siswa.
- Dashboard ringkasan: jumlah siswa, guru, kelas, dan yang hadir hari ini.

### Manajemen Data (Admin)

- CRUD **kelas, siswa, guru, jadwal pelajaran**, dan **akun pengguna**.
- **Import Excel** untuk data siswa, guru, dan jadwal, dengan template yang dapat diunduh dan laporan error per baris.
- **Naik kelas massal**: pilih kelas asal, centang siswa yang naik, lalu pilih kelas tujuan. Siswa tinggal kelas cukup tidak dicentang.
- **Status siswa** (aktif, lulus, keluar) dan **arsip siswa** lulus/keluar. Riwayat presensi tetap tersimpan.
- Upload foto dengan **fitur crop** (Cropper.js).
- Pencarian dan **filter** berbentuk checklist di setiap tabel.

### Antarmuka

- Responsif untuk HP dan laptop (sidebar menjadi menu hamburger di layar kecil).
- Menu menyesuaikan peran pengguna.

---

## Peran Pengguna

| Peran         | Hak akses                                                                                                                                              |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **Admin**     | Kelola semua data master (kelas, siswa, guru, jadwal, akun), import Excel, naik kelas, arsip, daftar wajah siswa, serta melihat rekap presensi harian. |
| **Guru**      | Presensi harian Face ID, input manual, rekap dan unduh laporan untuk kelas yang diajar, riwayat per siswa, jadwal mengajar, dan profil.                |
| **Walikelas** | Semua akses Guru, ditambah tutup presensi harian, rekap kelas sendiri (unduh Excel/PDF), rekap per siswa, dan detail siswa.                            |

Akun walikelas harus memiliki **kelas** pada pengaturan akunnya agar fitur kelasnya berfungsi.

---

## Teknologi

| Bagian           | Teknologi                                                                                    |
| ---------------- | -------------------------------------------------------------------------------------------- |
| Framework        | Laravel 12 (PHP 8.2)                                                                         |
| Autentikasi      | Laravel Breeze (Blade) dengan middleware peran buatan sendiri                                |
| Basis data       | MySQL                                                                                        |
| Antarmuka        | Blade, Bootstrap 5.3, Bootstrap Icons                                                        |
| Face recognition | [face-api.js](https://github.com/justadudewhohacks/face-api.js) 0.22.2 (berjalan di browser) |
| Crop foto        | Cropper.js 1.5.13                                                                            |
| Excel            | `maatwebsite/excel`                                                                          |
| PDF              | `barryvdh/laravel-dompdf`                                                                    |

---

## Cara Kerja Face ID

1. **Pendaftaran wajah (admin)**: dari halaman Detail Siswa, kamera mendeteksi wajah lalu menghitung **face descriptor**, yaitu 128 angka yang mewakili ciri wajah. Yang disimpan di database hanya descriptor ini, bukan foto wajah untuk pencocokan.
2. **Presensi (guru/walikelas)**: kamera mendeteksi wajah, lalu descriptor dikirim ke server.
3. **Pencocokan**: server menghitung **jarak Euclidean** antara descriptor yang masuk dengan descriptor semua siswa aktif. Siswa dengan jarak terkecil dianggap cocok bila jaraknya **di bawah 0,5**.
4. **Pencatatan**: bila cocok dan belum presensi hari ini, kehadiran dicatat sebagai **Hadir** beserta jam scan.

Deteksi dan pembuatan descriptor dilakukan **di browser**, sedangkan pencocokan dilakukan di server.

> Nilai ambang `0.5` ada di `PresensiController::prosesWajahHarian()`. Nilai lebih kecil membuat pencocokan lebih ketat (lebih sedikit salah kenali, tapi lebih sering gagal kenali).

---

## Instalasi Lokal

### Prasyarat

- PHP **8.2** atau lebih baru dengan ekstensi: `zip`, `gd`, `mbstring`, `fileinfo`, `pdo_mysql`
- Composer
- MySQL (misalnya lewat XAMPP)
- Node.js (opsional, hanya jika memakai asset bawaan Breeze)
- Browser modern dengan akses kamera

> Di XAMPP, aktifkan ekstensi di `C:\xampp\php\php.ini` dengan menghapus tanda `;` pada baris `extension=zip` dan `extension=gd`, lalu restart Apache.

### Langkah

```bash
# 1. Kloning repository
git clone https://github.com/USERNAME/presensi-smpn2-kertek.git
cd presensi-smpn2-kertek

# 2. Pasang dependensi PHP
composer install

# 3. Salin konfigurasi lingkungan
cp .env.example .env          # Windows CMD: copy .env.example .env

# 4. Buat application key
php artisan key:generate
```

### Konfigurasi `.env`

Buat database kosong di MySQL (misalnya lewat phpMyAdmin), lalu sesuaikan:

```env
APP_NAME="Presensi SMPN 2 Kertek"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presensi-sekolah
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan juga `config/app.php` memakai zona waktu yang benar, karena nama hari dan tanggal presensi bergantung padanya:

```php
'timezone' => 'Asia/Jakarta',
```

### Migrasi dan data awal

```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan storage:link
```

### Jalankan

```bash
php artisan serve
```

Buka **`http://localhost:8000`**.

> **Penting:** akses lewat `localhost` atau HTTPS. Browser memblokir kamera pada alamat `http://127.0.0.1` dan pada HTTP biasa.

---

## Model Face ID (Wajib)

face-api.js membutuhkan file model yang harus berada di **`public/face-models/`**. Tanpa file ini, pendaftaran wajah dan presensi gagal dengan galat `404` pada `...weights_manifest.json`.

Folder ini **harus ikut ter-commit** ke Git (jangan masukkan ke `.gitignore`), supaya ikut terbawa saat deploy.

Unduh 7 file berikut dari `https://github.com/justadudewhohacks/face-api.js/tree/master/weights`:

```
tiny_face_detector_model-weights_manifest.json
tiny_face_detector_model-shard1
face_landmark_68_model-weights_manifest.json
face_landmark_68_model-shard1
face_recognition_model-weights_manifest.json
face_recognition_model-shard1
face_recognition_model-shard2
```

**Windows (PowerShell):**

```powershell
mkdir public\face-models
cd public\face-models
$base = "https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights"
@(
  "tiny_face_detector_model-weights_manifest.json",
  "tiny_face_detector_model-shard1",
  "face_landmark_68_model-weights_manifest.json",
  "face_landmark_68_model-shard1",
  "face_recognition_model-weights_manifest.json",
  "face_recognition_model-shard1",
  "face_recognition_model-shard2"
) | ForEach-Object { Invoke-WebRequest "$base/$_" -OutFile $_ }
```

**Linux / macOS:**

```bash
mkdir -p public/face-models && cd public/face-models
base=https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights
for f in tiny_face_detector_model-weights_manifest.json tiny_face_detector_model-shard1 \
         face_landmark_68_model-weights_manifest.json face_landmark_68_model-shard1 \
         face_recognition_model-weights_manifest.json face_recognition_model-shard1 \
         face_recognition_model-shard2; do curl -O "$base/$f"; done
```

---

## Akun Awal

Seeder `AdminSeeder` membuat satu akun admin:

| Email                | Password   |
| -------------------- | ---------- |
| `admin@presensi.com` | `admin123` |

> **Ganti password ini segera** setelah login pertama, terutama di server yang dapat diakses publik. Akun guru dan walikelas dibuat oleh admin lewat menu **Manajemen Akun**.

---

## Alur Penggunaan

### Persiapan awal (admin, sekali di awal tahun ajaran)

1. Login sebagai admin.
2. **Data Kelas**: tambahkan kelas (contoh: `VII A`, `VIII B`, `IX C`).
3. **Data Guru**: tambahkan manual, atau import Excel.
4. **Data Siswa**: tambahkan manual, atau import Excel.
5. **Jadwal Pelajaran**: tambahkan manual, atau import Excel (opsional, dipakai untuk menentukan kelas yang diajar tiap guru).
6. **Manajemen Akun**: buat akun untuk setiap guru. Untuk walikelas, pilih peran **Walikelas** lalu isi **kelasnya**.
7. **Daftarkan wajah** tiap siswa: Data Siswa → Aksi → **Lihat Detail** → **Daftar Wajah** → arahkan wajah ke kamera → **Capture & Simpan Wajah**.

Tips pendaftaran wajah: wajah menghadap lurus, pencahayaan cukup merata, tanpa penghalang, dan hanya satu wajah dalam bingkai.

### Presensi harian (guru atau walikelas)

1. Buka menu **Presensi Harian**.
2. Klik **Mulai Face ID**, lalu arahkan kamera ke siswa satu per satu.
3. Hasil tampil di kartu hijau dan masuk ke **Log Presensi Hari Ini**.
4. Untuk siswa yang tidak masuk atau wajahnya tidak dikenali: pilih kelas di kartu **Belum Presensi**, klik ikon pensil, pilih status, isi keterangan, lalu **Simpan**.
5. Setelah selesai, **walikelas** menekan **Tutup Presensi Hari Ini**. Siswa kelasnya yang belum tercatat ditandai **Alpha**.

### Rekap dan laporan

- **Walikelas**: _Rekap Kelas Saya_ (unduh Excel/PDF), _Rekap Per Siswa_, lalu **Detail** untuk riwayat satu siswa.
- **Guru**: _Rekap Kelas Diajar_ dan _Riwayat Per Siswa_.
- **Admin**: _Rekap Presensi_ (per tanggal dan kelas).

### Kenaikan kelas (admin, akhir tahun ajaran)

1. Data Siswa → **Lainnya** → **Naik Kelas**.
2. Pilih **kelas asal**, centang siswa yang naik, pilih **kelas tujuan**, lalu proses.
3. Siswa yang tinggal kelas tidak dicentang. Siswa yang berbeda tujuan dapat diatur lewat **Edit**.
4. Kelas IX yang lulus atau siswa yang keluar: **Aksi** → **Update Status**. Mereka pindah ke **Arsip**.

Data wajah menempel ke siswa, bukan ke kelas, sehingga **siswa yang naik kelas tidak perlu mendaftar wajah ulang**.

---

## Format File Import Excel

Gunakan tombol **Download Template Excel** di halaman import masing-masing agar format sesuai. Baris pertama harus berisi nama kolom persis seperti di bawah (huruf kecil, memakai garis bawah, tanpa spasi tambahan).

**Siswa**

| nama_lengkap | nisn       | nis | kelas | jenis_kelamin |
| ------------ | ---------- | --- | ----- | ------------- |
| Ahmad Fauzi  | 1234567890 | 001 | VII A | L             |

- `nama_lengkap`, `nisn`, `kelas`, `jenis_kelamin` wajib diisi. `nis` boleh kosong.
- `kelas` harus sama persis dengan nama kelas yang sudah ada.
- `jenis_kelamin` hanya `L` atau `P`.
- NISN yang sudah terdaftar dilewati.

**Guru**

| nama_lengkap | nip                | mata_pelajaran | no_hp        |
| ------------ | ------------------ | -------------- | ------------ |
| Budi Santoso | 198501012010011001 | Matematika     | 081234567890 |

**Jadwal**

| kelas | nama_guru    | mata_pelajaran | hari  | jam_mulai | jam_selesai |
| ----- | ------------ | -------------- | ----- | --------- | ----------- |
| VII A | Budi Santoso | Matematika     | Senin | 07:00     | 08:30       |

- `nama_guru` harus sama persis dengan data guru. Import guru dulu sebelum import jadwal.
- `hari` berisi Senin sampai Sabtu. Jam memakai format 24 jam.

Baris yang gagal tidak membatalkan baris lain. Daftar error per baris ditampilkan setelah import.

---

## Struktur Database

| Tabel              | Isi utama                                                                                                                                  |
| ------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ |
| `users`            | Akun pengguna: `name`, `email`, `password`, `role` (`admin`/`guru`/`walikelas`), `guru_id`, `kelas_id`                                     |
| `kelas`            | `nama_kelas`, `tingkat` (VII/VIII/IX)                                                                                                      |
| `siswa`            | `nama_lengkap`, `nisn`, `nis`, `kelas_id`, `foto`, `jenis_kelamin`, `status`, `keterangan_status`, `tahun_lulus`, `face_descriptor`        |
| `guru`             | `nama_lengkap`, `nip`, `mata_pelajaran`, `foto`, `no_hp`                                                                                   |
| `jadwal_pelajaran` | `kelas_id`, `guru_id`, `mata_pelajaran`, `hari`, `jam_mulai`, `jam_selesai`                                                                |
| `presensi`         | `siswa_id`, `jadwal_id` (**kosong** untuk presensi harian), `tanggal`, `jam_scan`, `status` (`Hadir`/`Izin`/`Sakit`/`Alpha`), `keterangan` |

Catatan desain:

- Presensi harian disimpan dengan `jadwal_id = NULL`. Semua rekap hanya menghitung baris tersebut, sehingga data presensi per mapel dari versi lama tidak dihitung ganda.
- `face_descriptor` berisi 128 angka dalam format JSON (`longText`).

---

## Struktur Folder

```
app/
├── Exports/            # Template Excel dan ekspor rekap (Excel)
├── Imports/            # Import siswa, guru, jadwal
├── Http/
│   ├── Controllers/    # Kelas, Siswa, Guru, Jadwal, User, Presensi, Dashboard, Profile
│   └── Middleware/     # RoleMiddleware (pembatas akses per peran)
└── Models/             # User, Kelas, Siswa, Guru, JadwalPelajaran, Presensi
database/
├── migrations/
└── seeders/            # AdminSeeder
public/
└── face-models/        # Model face-api.js (wajib ada)
resources/views/
├── layouts/app.blade.php
├── auth/               # Halaman login
├── kelas/ siswa/ guru/ jadwal/ user/
├── presensi/           # harian, rekap, rekap-guru, rekap-kelas, rekap-per-siswa, ...
├── jadwal-guru/ profile/
routes/web.php
```

## Pengembang

- **Nama:** _(Dimas Wahyu Ramadhani)_
- **NIM:** _(2023150001)_
- **Program Studi:** Teknik Informatika
- **Dosen Pembimbing:** _(Nahar Mardiyantoro, S.Kom., M.Kom.)_
- **Lokasi KP:** SMPN 2 Kertek
