<?php
namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalGuruController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $guru  = $user->guru;

        $jadwal = JadwalPelajaran::with('kelas')
            ->where('guru_id', $user->guru_id)
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        // Hitung total jam per minggu
        $totalMenit = 0;
        foreach ($jadwal as $j) {
            $mulai   = Carbon::parse($j->jam_mulai);
            $selesai = Carbon::parse($j->jam_selesai);
            $totalMenit += $mulai->diffInMinutes($selesai);
        }
        $totalJam  = floor($totalMenit / 60);
        $sisaMenit = $totalMenit % 60;

        return view('jadwal-guru.index', compact(
            'guru', 'jadwal', 'totalJam', 'sisaMenit'
        ));
    }
}