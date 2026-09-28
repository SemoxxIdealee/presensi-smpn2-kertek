<?php
namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\PresensiExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PresensiController extends Controller
{
    // =================== SCAN ===================
public function scan()
{
    $user    = auth()->user();
    $hariMap = [
        'Sunday' => 'Minggu', 'Monday'    => 'Senin',
        'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis', 'Friday'    => 'Jumat',
        'Saturday' => 'Sabtu',
    ];
    $hariIni = $hariMap[Carbon::now()->englishDayOfWeek] ?? '';

    $jadwalHariIni = JadwalPelajaran::with('kelas')
        ->where('guru_id', $user->guru_id)
        ->where('hari', $hariIni)
        ->orderBy('jam_mulai')
        ->get();

    // Load log presensi hari ini untuk semua jadwal guru ini
    $jadwalIds = $jadwalHariIni->pluck('id');
    $logHariIni = Presensi::with(['siswa.kelas'])
        ->whereIn('jadwal_id', $jadwalIds)
        ->whereDate('tanggal', today())
        ->orderBy('jam_scan', 'desc')
        ->get();

    return view('presensi.scan', compact('jadwalHariIni', 'hariIni', 'logHariIni'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nisn'      => 'required|string',
            'jadwal_id' => 'required|exists:jadwal_pelajaran,id',
        ]);

        $siswa = Siswa::where('nisn', $request->nisn)->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa dengan NISN ini tidak ditemukan!'
            ]);
        }

        $sudahPresensi = Presensi::where('siswa_id', $siswa->id)
            ->where('jadwal_id', $request->jadwal_id)
            ->whereDate('tanggal', today())
            ->first();

        if ($sudahPresensi) {
            return response()->json([
                'success' => false,
                'message' => $siswa->nama_lengkap . ' sudah melakukan presensi!'
            ]);
        }

        Presensi::create([
            'siswa_id'  => $siswa->id,
            'jadwal_id' => $request->jadwal_id,
            'tanggal'   => today(),
            'jam_scan'  => now()->format('H:i:s'),
            'status'    => 'Hadir',
        ]);

        return response()->json([
            'success' => true,
            'message' => $siswa->nama_lengkap . ' ✅ Berhasil presensi!',
            'siswa'   => [
                'nama'  => $siswa->nama_lengkap,
                'nisn'  => $siswa->nisn,
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'foto'  => $siswa->foto ? asset('storage/' . $siswa->foto) : null,
                'jam'   => now()->format('H:i'),
            ]
        ]);
    }

    // Ambil daftar siswa belum presensi
public function belumPresensi(Request $request)
{
    $jadwalId = $request->jadwal_id;

    if (!$jadwalId) {
        return response()->json([]);
    }

    $jadwal = JadwalPelajaran::with('kelas')->find($jadwalId);

    if (!$jadwal) {
        return response()->json([]);
    }

    // Ambil semua siswa di kelas ini
    $semuaSiswa = Siswa::where('kelas_id', $jadwal->kelas_id)
                       ->orderBy('nama_lengkap')
                       ->get();

    // Ambil siswa yang sudah presensi hari ini
    $sudahPresensi = Presensi::where('jadwal_id', $jadwalId)
                             ->whereDate('tanggal', today())
                             ->pluck('siswa_id')
                             ->toArray();

    // Filter yang belum
    $belum = $semuaSiswa->filter(fn($s) => !in_array($s->id, $sudahPresensi))
                        ->values();

    return response()->json($belum->map(fn($s) => [
        'id'    => $s->id,
        'nama'  => $s->nama_lengkap,
        'nisn'  => $s->nisn,
        'foto'  => $s->foto ? asset('storage/' . $s->foto) : null,
    ]));
}

// Input presensi manual (Sakit/Izin/Alpha)
public function inputManual(Request $request)
{
    $request->validate([
        'siswa_id'   => 'required|exists:siswa,id',
        'jadwal_id'  => 'required|exists:jadwal_pelajaran,id',
        'status'     => 'required|in:Sakit,Izin,Alpha',
        'keterangan' => 'nullable|string|max:255',
    ]);

    // Cek sudah presensi belum
    $sudah = Presensi::where('siswa_id', $request->siswa_id)
                     ->where('jadwal_id', $request->jadwal_id)
                     ->whereDate('tanggal', today())
                     ->first();

    if ($sudah) {
        return response()->json([
            'success' => false,
            'message' => 'Siswa ini sudah tercatat presensinya!'
        ]);
    }

    $siswa = Siswa::find($request->siswa_id);

    Presensi::create([
        'siswa_id'   => $request->siswa_id,
        'jadwal_id'  => $request->jadwal_id,
        'tanggal'    => today(),
        'jam_scan'   => now()->format('H:i:s'),
        'status'     => $request->status,
        'keterangan' => $request->keterangan,
    ]);

    return response()->json([
        'success' => true,
        'message' => $siswa->nama_lengkap . ' dicatat sebagai ' . $request->status,
        'siswa_id' => $siswa->id,
    ]);
}
    // =================== REKAP ADMIN ===================
    public function rekap(Request $request)
    {
        $kelas   = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $tanggal = $request->tanggal ?? today()->format('Y-m-d');
        $kelasId = $request->kelas_id;

        $query = Presensi::with(['siswa.kelas', 'jadwal.guru'])
            ->whereDate('tanggal', $tanggal);

        if ($kelasId) {
            $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasId));
        }

        $presensi = $query->orderBy('jam_scan')->get();

        return view('presensi.rekap', compact('presensi', 'kelas', 'tanggal', 'kelasId'));
    }

    // =================== REKAP GURU ===================
    public function rekapGuru(Request $request)
    {
        $user    = auth()->user();
        $periode = $request->periode ?? 'bulan';
        $bulan   = $request->bulan   ?? now()->month;
        $tahun   = $request->tahun   ?? now()->year;

        $query = Presensi::with(['siswa.kelas', 'jadwal'])
            ->whereHas('jadwal', fn($q) => $q->where('guru_id', $user->guru_id));

        $query = $this->filterPeriode($query, $periode, $bulan, $tahun);
        $presensi = $query->orderBy('tanggal')->orderBy('jam_scan')->get();
        $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);

        return view('presensi.rekap-guru', compact('presensi', 'periode', 'bulan', 'tahun', 'subtitle'));
    }

    public function downloadGuru(Request $request)
    {
        $user    = auth()->user();
        $periode = $request->periode ?? 'bulan';
        $bulan   = $request->bulan   ?? now()->month;
        $tahun   = $request->tahun   ?? now()->year;
        $format  = $request->format  ?? 'excel';

        $query = Presensi::with(['siswa.kelas', 'jadwal.guru'])
            ->whereHas('jadwal', fn($q) => $q->where('guru_id', $user->guru_id));

        $query    = $this->filterPeriode($query, $periode, $bulan, $tahun);
        $presensi = $query->orderBy('tanggal')->get();
        $judul    = 'Rekap Presensi - ' . $user->guru->mata_pelajaran;
        $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);

        return $this->downloadFile($format, $presensi, $judul, $subtitle);
    }

    // =================== REKAP WALIKELAS ===================
    public function rekapKelas(Request $request)
    {
        $user    = auth()->user();
        $kelasId = $user->kelas_id;
        $periode = $request->periode ?? 'bulan';
        $bulan   = $request->bulan   ?? now()->month;
        $tahun   = $request->tahun   ?? now()->year;

        $query = Presensi::with(['siswa.kelas', 'jadwal.guru'])
            ->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasId));

        $query    = $this->filterPeriode($query, $periode, $bulan, $tahun);
        $presensi = $query->orderBy('tanggal')->orderBy('jam_scan')->get();
        $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);
        $namaKelas = $user->kelas->nama_kelas ?? '-';

        return view('presensi.rekap-kelas', compact(
            'presensi', 'periode', 'bulan', 'tahun', 'subtitle', 'namaKelas'
        ));
    }

    public function downloadKelas(Request $request)
    {
        $user    = auth()->user();
        $kelasId = $user->kelas_id;
        $periode = $request->periode ?? 'bulan';
        $bulan   = $request->bulan   ?? now()->month;
        $tahun   = $request->tahun   ?? now()->year;
        $format  = $request->format  ?? 'excel';

        $query = Presensi::with(['siswa.kelas', 'jadwal.guru'])
            ->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasId));

        $query    = $this->filterPeriode($query, $periode, $bulan, $tahun);
        $presensi = $query->orderBy('tanggal')->get();
        $judul    = 'Rekap Presensi Kelas ' . ($user->kelas->nama_kelas ?? '-');
        $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);

        return $this->downloadFile($format, $presensi, $judul, $subtitle);
    }

    // =================== HELPER ===================
    private function filterPeriode($query, $periode, $bulan, $tahun)
    {
        if ($periode === 'bulan') {
            $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        } elseif ($periode === 'semester1') {
            $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', '>=', 1)->whereMonth('tanggal', '<=', 6);
        } elseif ($periode === 'semester2') {
            $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', '>=', 7)->whereMonth('tanggal', '<=', 12);
        } elseif ($periode === 'tahunan') {
            $query->whereYear('tanggal', $tahun);
        }
        return $query;
    }

    private function subtitlePeriode($periode, $bulan, $tahun)
    {
        $namaBulan = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
        if ($periode === 'bulan')      return 'Bulan ' . ($namaBulan[$bulan] ?? '') . ' ' . $tahun;
        if ($periode === 'semester1')  return 'Semester 1 (Januari - Juni) ' . $tahun;
        if ($periode === 'semester2')  return 'Semester 2 (Juli - Desember) ' . $tahun;
        if ($periode === 'tahunan')    return 'Tahun ' . $tahun;
        return '';
    }

    private function downloadFile($format, $presensi, $judul, $subtitle)
    {
        $filename = str_replace(' ', '_', $judul) . '_' . str_replace(' ', '_', $subtitle);

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('presensi.pdf.rekap', compact('presensi', 'judul', 'subtitle'))
                      ->setPaper('a4', 'landscape');
            return $pdf->download($filename . '.pdf');
        }

        return Excel::download(new PresensiExport($presensi, $judul), $filename . '.xlsx');
    }
// Rekap per siswa untuk walikelas
public function rekapPerSiswa(Request $request)
{
    $user    = auth()->user();
    $kelasId = $user->kelas_id;
    $tahun   = $request->tahun ?? now()->year;
    $bulan   = $request->bulan ?? now()->month;
    $periode = $request->periode ?? 'bulan';

    // Ambil semua siswa di kelas ini
    $siswaList = \App\Models\Siswa::where('kelas_id', $kelasId)
                                  ->where('status', 'aktif')
                                  ->orderBy('nama_lengkap')
                                  ->get();

    // Ambil semua jadwal di kelas ini
    $jadwalIds = \App\Models\JadwalPelajaran::where('kelas_id', $kelasId)
                                            ->pluck('id');

    // Query presensi
    $query = \App\Models\Presensi::whereIn('jadwal_id', $jadwalIds);
    $query = $this->filterPeriode($query, $periode, $bulan, $tahun);

    $presensiData = $query->get();

    // Hitung statistik per siswa
    $rekapSiswa = $siswaList->map(function ($siswa) use ($presensiData) {
        $presensiSiswa = $presensiData->where('siswa_id', $siswa->id);

        $hadir = $presensiSiswa->where('status', 'Hadir')->count();
        $izin  = $presensiSiswa->where('status', 'Izin')->count();
        $sakit = $presensiSiswa->where('status', 'Sakit')->count();
        $alpha = $presensiSiswa->where('status', 'Alpha')->count();
        $total = $hadir + $izin + $sakit + $alpha;

        $persentase = $total > 0 ? round(($hadir / $total) * 100) : 0;

        return [
            'siswa'      => $siswa,
            'hadir'      => $hadir,
            'izin'       => $izin,
            'sakit'      => $sakit,
            'alpha'      => $alpha,
            'total'      => $total,
            'persentase' => $persentase,
        ];
    });

    $namaKelas = $user->kelas->nama_kelas ?? '-';
    $subtitle  = $this->subtitlePeriode($periode, $bulan, $tahun);

    return view('presensi.rekap-per-siswa', compact(
        'rekapSiswa', 'namaKelas', 'periode',
        'bulan', 'tahun', 'subtitle'
    ));
}

// Detail presensi satu siswa untuk walikelas
public function detailSiswa(Request $request, $siswaId)
{
    $user    = auth()->user();
    $siswa   = \App\Models\Siswa::with('kelas')->findOrFail($siswaId);
    $tahun   = $request->tahun ?? now()->year;
    $bulan   = $request->bulan ?? now()->month;
    $periode = $request->periode ?? 'bulan';

    $jadwalIds = \App\Models\JadwalPelajaran::where('kelas_id', $siswa->kelas_id)
                                            ->pluck('id');

    $query = \App\Models\Presensi::with(['jadwal.guru'])
                                  ->where('siswa_id', $siswaId)
                                  ->whereIn('jadwal_id', $jadwalIds);

    $query    = $this->filterPeriode($query, $periode, $bulan, $tahun);
    $presensi = $query->orderBy('tanggal')->get();
    $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);

    $hadir = $presensi->where('status', 'Hadir')->count();
    $izin  = $presensi->where('status', 'Izin')->count();
    $sakit = $presensi->where('status', 'Sakit')->count();
    $alpha = $presensi->where('status', 'Alpha')->count();
    $total = $hadir + $izin + $sakit + $alpha;
    $persentase = $total > 0 ? round(($hadir / $total) * 100) : 0;

    return view('presensi.detail-siswa', compact(
        'siswa', 'presensi', 'hadir', 'izin',
        'sakit', 'alpha', 'total', 'persentase',
        'periode', 'bulan', 'tahun', 'subtitle'
    ));
}
// Riwayat presensi per siswa untuk guru
public function riwayatSiswaGuru(Request $request)
{
    $user    = auth()->user();
    $periode = $request->periode ?? 'bulan';
    $bulan   = $request->bulan   ?? now()->month;
    $tahun   = $request->tahun   ?? now()->year;
    $kelasId = $request->kelas_id;

    // Ambil semua jadwal guru ini
    $jadwal = \App\Models\JadwalPelajaran::with('kelas')
        ->where('guru_id', $user->guru_id)
        ->orderBy('hari')
        ->get();

    // Ambil kelas yang diajar guru ini
    $kelasList = $jadwal->pluck('kelas')->unique('id')->filter();

    // Ambil jadwal IDs sesuai filter kelas
    $jadwalIds = $kelasId
        ? $jadwal->where('kelas_id', $kelasId)->pluck('id')
        : $jadwal->pluck('id');

    // Ambil siswa yang ada di kelas yang diajar
    $kelasIds = $kelasId
        ? [$kelasId]
        : $jadwal->pluck('kelas_id')->unique()->toArray();

    $siswaList = \App\Models\Siswa::whereIn('kelas_id', $kelasIds)
                                   ->where('status', 'aktif')
                                   ->orderBy('nama_lengkap')
                                   ->get();

    // Query presensi
    $query = \App\Models\Presensi::whereIn('jadwal_id', $jadwalIds);
    $query = $this->filterPeriode($query, $periode, $bulan, $tahun);
    $presensiData = $query->get();

    // Hitung statistik per siswa
    $rekapSiswa = $siswaList->map(function ($siswa) use ($presensiData) {
        $presensiSiswa = $presensiData->where('siswa_id', $siswa->id);

        $hadir = $presensiSiswa->where('status', 'Hadir')->count();
        $izin  = $presensiSiswa->where('status', 'Izin')->count();
        $sakit = $presensiSiswa->where('status', 'Sakit')->count();
        $alpha = $presensiSiswa->where('status', 'Alpha')->count();
        $total = $hadir + $izin + $sakit + $alpha;
        $persentase = $total > 0 ? round(($hadir / $total) * 100) : 0;

        return [
            'siswa'      => $siswa,
            'hadir'      => $hadir,
            'izin'       => $izin,
            'sakit'      => $sakit,
            'alpha'      => $alpha,
            'total'      => $total,
            'persentase' => $persentase,
        ];
    });

    $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);

    return view('presensi.riwayat-siswa-guru', compact(
        'rekapSiswa', 'kelasList', 'kelasId',
        'periode', 'bulan', 'tahun', 'subtitle'
    ));
}
public function faceId()
{
    $user    = auth()->user();
    $hariMap = [
        'Sunday' => 'Minggu', 'Monday'    => 'Senin',
        'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis', 'Friday'    => 'Jumat',
        'Saturday' => 'Sabtu',
    ];
    $hariIni = $hariMap[Carbon::now()->englishDayOfWeek] ?? '';

    $jadwalHariIni = JadwalPelajaran::with('kelas')
        ->where('guru_id', $user->guru_id)
        ->where('hari', $hariIni)
        ->orderBy('jam_mulai')
        ->get();

    $logHariIni = Presensi::with(['siswa.kelas'])
        ->whereIn('jadwal_id', $jadwalHariIni->pluck('id'))
        ->whereDate('tanggal', today())
        ->orderBy('jam_scan', 'desc')
        ->get();

    return view('presensi.face-id', compact('jadwalHariIni', 'hariIni', 'logHariIni'));
}

public function prosesWajah(Request $request)
{
    $request->validate([
        'jadwal_id'       => 'required|exists:jadwal_pelajaran,id',
        'face_descriptor' => 'required|string',
    ]);

    $jadwal   = JadwalPelajaran::find($request->jadwal_id);
    $deskInput = json_decode($request->face_descriptor);

    // Ambil semua siswa di kelas ini yang punya face descriptor
    $siswaList = Siswa::where('kelas_id', $jadwal->kelas_id)
                      ->where('status', 'aktif')
                      ->whereNotNull('face_descriptor')
                      ->get();

    $cocok     = null;
    $threshold = 0.5; // Semakin kecil semakin ketat

    foreach ($siswaList as $siswa) {
        $deskDb   = json_decode($siswa->face_descriptor);
        $distance = $this->euclideanDistance($deskInput, $deskDb);

        if ($distance < $threshold) {
            $cocok = $siswa;
            $threshold = $distance; // ambil yang paling mirip
        }
    }

    if (!$cocok) {
        return response()->json([
            'success' => false,
            'message' => 'Wajah tidak dikenali!'
        ]);
    }

    // Cek sudah presensi belum
    $sudah = Presensi::where('siswa_id', $cocok->id)
                     ->where('jadwal_id', $request->jadwal_id)
                     ->whereDate('tanggal', today())
                     ->first();

    if ($sudah) {
        return response()->json([
            'success' => false,
            'message' => $cocok->nama_lengkap . ' sudah melakukan presensi!'
        ]);
    }

    Presensi::create([
        'siswa_id'  => $cocok->id,
        'jadwal_id' => $request->jadwal_id,
        'tanggal'   => today(),
        'jam_scan'  => now()->format('H:i:s'),
        'status'    => 'Hadir',
    ]);

    return response()->json([
        'success' => true,
        'message' => $cocok->nama_lengkap . ' ✅ Berhasil presensi!',
        'siswa'   => [
            'nama'  => $cocok->nama_lengkap,
            'nisn'  => $cocok->nisn,
            'kelas' => $cocok->kelas->nama_kelas ?? '-',
            'foto'  => $cocok->foto ? asset('storage/' . $cocok->foto) : null,
            'jam'   => now()->format('H:i'),
        ]
    ]);
}

private function euclideanDistance($desc1, $desc2)
{
    $sum = 0;
    for ($i = 0; $i < count($desc1); $i++) {
        $sum += pow($desc1[$i] - $desc2[$i], 2);
    }
    return sqrt($sum);
}
}