<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\ProfileGuruController;
use App\Http\Controllers\JadwalGuruController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile guru & walikelas
    Route::middleware(['role:guru,walikelas'])->group(function () {
        Route::get('/profile', [ProfileGuruController::class, 'index'])->name('profile.index');
        Route::put('/profile', [ProfileGuruController::class, 'update'])->name('profile.update');
        Route::get('/jadwal-saya', [JadwalGuruController::class, 'index'])->name('jadwal.saya');
    });

// Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);

        Route::get('/siswa/arsip', [SiswaController::class, 'arsip'])->name('siswa.arsip');
        Route::get('/siswa/naik-kelas', [SiswaController::class, 'naikKelasForm'])->name('siswa.naikKelas');
        Route::post('/siswa/naik-kelas', [SiswaController::class, 'naikKelas'])->name('siswa.naikKelas.proses');
        Route::get('/siswa/by-kelas', [SiswaController::class, 'getSiswaByKelas'])->name('siswa.byKelas');
        Route::patch('/siswa/{siswa}/status', [SiswaController::class, 'updateStatus'])->name('siswa.updateStatus');
        Route::patch('/siswa/{siswa}/aktifkan', [SiswaController::class, 'kembalikanAktif'])->name('siswa.aktifkan');
        Route::get('/siswa/import', [SiswaController::class, 'importForm'])->name('siswa.importForm');
        Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
        Route::post('/siswa/{siswa}/face', [SiswaController::class, 'saveFace'])->name('siswa.saveFace');
        Route::get('/siswa/template', [SiswaController::class, 'downloadTemplate'])->name('siswa.template');
        Route::get('/siswa/{siswa}/download-qr', [SiswaController::class, 'downloadQr'])->name('siswa.downloadQr');
        Route::resource('siswa', SiswaController::class);

        Route::get('/guru/import', [GuruController::class, 'importForm'])->name('guru.importForm');
Route::post('/guru/import', [GuruController::class, 'import'])->name('guru.import');
Route::get('/guru/template', [GuruController::class, 'downloadTemplate'])->name('guru.template');
        Route::resource('guru', GuruController::class);
        Route::get('/jadwal/import', [JadwalController::class, 'importForm'])->name('jadwal.importForm');
Route::post('/jadwal/import', [JadwalController::class, 'import'])->name('jadwal.import');
Route::get('/jadwal/template', [JadwalController::class, 'downloadTemplate'])->name('jadwal.template');
        Route::resource('jadwal', JadwalController::class);
        Route::resource('user', UserController::class)->except(['show']);
    });

// Guru & Walikelas
Route::middleware(['role:guru,walikelas'])->group(function () {
    // Face ID Presensi (pengganti QR scan)
    Route::get('/presensi/face', [PresensiController::class, 'faceId'])->name('presensi.faceId');
    Route::post('/presensi/face', [PresensiController::class, 'prosesWajah'])->name('presensi.prosesWajah');

    // Daftar siswa belum presensi & input manual
    Route::get('/presensi/belum', [PresensiController::class, 'belumPresensi'])->name('presensi.belum');
    Route::post('/presensi/manual', [PresensiController::class, 'inputManual'])->name('presensi.manual');

    // Rekap & download
    Route::get('/presensi/rekap-guru', [PresensiController::class, 'rekapGuru'])->name('presensi.rekapGuru');
    Route::get('/presensi/download-guru', [PresensiController::class, 'downloadGuru'])->name('presensi.downloadGuru');

    // Riwayat per siswa
    Route::get('/presensi/riwayat-siswa', [PresensiController::class, 'riwayatSiswaGuru'])->name('presensi.riwayatSiswa');
});

    // Walikelas only
    Route::middleware(['role:walikelas'])->group(function () {
        Route::get('/presensi/rekap-kelas', [PresensiController::class, 'rekapKelas'])->name('presensi.rekapKelas');
        Route::get('/presensi/download-kelas', [PresensiController::class, 'downloadKelas'])->name('presensi.downloadKelas');
        Route::get('/presensi/rekap-per-siswa', [PresensiController::class, 'rekapPerSiswa'])->name('presensi.rekapPerSiswa');
Route::get('/presensi/detail-siswa/{siswa}', [PresensiController::class, 'detailSiswa'])->name('presensi.detailSiswa');
    });

    // Admin rekap
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/presensi/rekap', [PresensiController::class, 'rekap'])->name('presensi.rekap');
    });

});

require __DIR__.'/auth.php';