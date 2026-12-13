<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::where('status', 'aktif')->count();
        $totalGuru  = Guru::count();
        $totalKelas = Kelas::count();
        $totalHadir = Presensi::whereNull('jadwal_id')
            ->whereDate('tanggal', today())
            ->where('status', 'Hadir')
            ->count();

        return view('dashboard', compact('totalSiswa', 'totalGuru', 'totalKelas', 'totalHadir'));
    }
}