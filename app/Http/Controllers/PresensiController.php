<?php

namespace App\Http\Controllers;

use App\Exports\PresensiExport;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PresensiController extends Controller
{
    // =================== PRESENSI HARIAN (FACE ID) ===================
    public function harian()
    {
        $kelas        = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $kelasDefault = auth()->user()->kelas_id;
        $hari = Presensi::with('siswa.kelas')
            ->whereNull('jadwal_id')
            ->whereDate('tanggal', today())
            ->orderByDesc('id')
            ->get();

        return view('presensi.harian', compact('kelas', 'kelasDefault', 'hari'));
    }

    public function belumHarian(Request $request)
    {
        $kelasId = $request->kelas_id ?: auth()->user()->kelas_id;
        if (!$kelasId) {
            return response()->json([]);
        }

        $sudah = Presensi::whereNull('jadwal_id')->whereDate('tanggal', today())->pluck('siswa_id');

        return response()->json(
            Siswa::where('kelas_id', $kelasId)
                ->where('status', 'aktif')
                ->whereNotIn('id', $sudah)
                ->orderBy('nama_lengkap')
                ->get()
                ->map(fn($s) => [
                    'id'   => $s->id,
                    'nama' => $s->nama_lengkap,
                    'nisn' => $s->nisn,
                    'foto' => $s->foto ? asset('storage/' . $s->foto) : null,
                ])
        );
    }

    public function prosesWajahHarian(Request $request)
    {
        $request->validate(['face_descriptor' => 'required|string']);

        $input = json_decode($request->face_descriptor);
        if (!is_array($input) || count($input) !== 128) {
            return response()->json(['success' => false, 'message' => 'Data wajah tidak valid!']);
        }

        $cocok   = null;
        $terbaik = 0.5; // makin kecil makin ketat

        $siswaList = Siswa::with('kelas')
            ->where('status', 'aktif')
            ->whereNotNull('face_descriptor')
            ->get();

        foreach ($siswaList as $s) {
            $db = json_decode($s->face_descriptor);
            if (!is_array($db) || count($db) !== 128) {
                continue;
            }

            $jarak = $this->euclideanDistance($input, $db);
            if ($jarak < $terbaik) {
                $terbaik = $jarak;
                $cocok   = $s;
            }
        }

        if (!$cocok) {
            return response()->json(['success' => false, 'message' => 'Wajah tidak dikenali!']);
        }

        $sudah = Presensi::where('siswa_id', $cocok->id)
            ->whereNull('jadwal_id')
            ->whereDate('tanggal', today())
            ->first();

        if ($sudah) {
            return response()->json([
                'success' => false,
                'message' => $cocok->nama_lengkap . ($sudah->status === 'Hadir'
                    ? ' sudah presensi pukul ' . substr($sudah->jam_scan, 0, 5)
                    : ' sudah tercatat ' . $sudah->status . '. Hubungi walikelas.'),
            ]);
        }

        Presensi::create([
            'siswa_id'  => $cocok->id,
            'jadwal_id' => null,
            'tanggal'   => today()->toDateString(),
            'jam_scan'  => now()->format('H:i:s'),
            'status'    => 'Hadir',
        ]);

        return response()->json([
            'success' => true,
            'siswa'   => [
                'nama'   => $cocok->nama_lengkap,
                'nisn'   => $cocok->nisn,
                'kelas'  => $cocok->kelas->nama_kelas ?? '-',
                'foto'   => $cocok->foto ? asset('storage/' . $cocok->foto) : null,
                'jam'    => now()->format('H:i'),
                'status' => 'Hadir',
            ],
        ]);
    }

    public function inputManualHarian(Request $request)
    {
        $request->validate([
            'siswa_id'   => 'required|exists:siswa,id',
            'status'     => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $siswa = Siswa::with('kelas')->find($request->siswa_id);

        // updateOrCreate: walikelas bisa mengoreksi, misalnya Alpha menjadi Sakit
        Presensi::updateOrCreate(
            ['siswa_id' => $siswa->id, 'jadwal_id' => null, 'tanggal' => today()->toDateString()],
            [
                'jam_scan'   => $request->status === 'Hadir' ? now()->format('H:i:s') : null,
                'status'     => $request->status,
                'keterangan' => $request->keterangan ?: ($request->status === 'Hadir' ? 'Input manual' : null),
            ]
        );

        return response()->json([
            'success' => true,
            'siswa'   => [
                'nama'   => $siswa->nama_lengkap,
                'kelas'  => $siswa->kelas->nama_kelas ?? '-',
                'foto'   => $siswa->foto ? asset('storage/' . $siswa->foto) : null,
                'jam'    => now()->format('H:i'),
                'status' => $request->status,
            ],
        ]);
    }

    // Walikelas menutup hari: siswa yang belum tercatat otomatis Alpha
    public function tutupHari()
    {
        $kelasId = auth()->user()->kelas_id;
        abort_if(!$kelasId, 403, 'Hanya walikelas yang bisa menutup presensi.');

        $sudah = Presensi::whereNull('jadwal_id')->whereDate('tanggal', today())->pluck('siswa_id');

        $belum = Siswa::where('kelas_id', $kelasId)
            ->where('status', 'aktif')
            ->whereNotIn('id', $sudah)
            ->get();

        foreach ($belum as $s) {
            Presensi::create([
                'siswa_id'   => $s->id,
                'jadwal_id'  => null,
                'tanggal'    => today()->toDateString(),
                'jam_scan'   => null,
                'status'     => 'Alpha',
                'keterangan' => 'Tidak melakukan presensi',
            ]);
        }

        return back()->with('success', $belum->count() . ' siswa ditandai Alpha.');
    }

    // =================== REKAP ADMIN ===================
    public function rekap(Request $request)
    {
        $kelas   = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $tanggal = $request->tanggal ?? today()->format('Y-m-d');
        $kelasId = $request->kelas_id;

        $query = Presensi::with('siswa.kelas')->whereNull('jadwal_id')->whereDate('tanggal', $tanggal);

        if ($kelasId) {
            $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasId));
        }

        $presensi = $query->orderBy('jam_scan')->get();

        return view('presensi.rekap', compact('presensi', 'kelas', 'tanggal', 'kelasId'));
    }

    // =================== REKAP GURU (kelas yang diajar) ===================
    public function rekapGuru(Request $request)
    {
        [$periode, $bulan, $tahun] = $this->parameterPeriode($request);

        $query = Presensi::with('siswa.kelas')
            ->whereNull('jadwal_id')
            ->whereHas('siswa', fn($q) => $q->whereIn('kelas_id', $this->kelasDiajar()));

        $presensi = $this->filterPeriode($query, $periode, $bulan, $tahun)
            ->orderBy('tanggal')->orderBy('jam_scan')->get();
        $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);

        return view('presensi.rekap-guru', compact('presensi', 'periode', 'bulan', 'tahun', 'subtitle'));
    }

    public function downloadGuru(Request $request)
    {
        [$periode, $bulan, $tahun] = $this->parameterPeriode($request);

        $query = Presensi::with('siswa.kelas')
            ->whereNull('jadwal_id')
            ->whereHas('siswa', fn($q) => $q->whereIn('kelas_id', $this->kelasDiajar()));

        $presensi = $this->filterPeriode($query, $periode, $bulan, $tahun)->orderBy('tanggal')->get();

        return $this->downloadFile(
            $request->format ?? 'excel',
            $presensi,
            'Rekap Presensi Kelas yang Diajar',
            $this->subtitlePeriode($periode, $bulan, $tahun)
        );
    }

    // =================== REKAP WALIKELAS ===================
    public function rekapKelas(Request $request)
    {
        $user = auth()->user();
        [$periode, $bulan, $tahun] = $this->parameterPeriode($request);

        $query = Presensi::with('siswa.kelas')
            ->whereNull('jadwal_id')
            ->whereHas('siswa', fn($q) => $q->where('kelas_id', $user->kelas_id));

        $presensi  = $this->filterPeriode($query, $periode, $bulan, $tahun)
            ->orderBy('tanggal')->orderBy('jam_scan')->get();
        $subtitle  = $this->subtitlePeriode($periode, $bulan, $tahun);
        $namaKelas = $user->kelas->nama_kelas ?? '-';

        return view('presensi.rekap-kelas', compact('presensi', 'periode', 'bulan', 'tahun', 'subtitle', 'namaKelas'));
    }

    public function downloadKelas(Request $request)
    {
        $user = auth()->user();
        [$periode, $bulan, $tahun] = $this->parameterPeriode($request);

        $query = Presensi::with('siswa.kelas')
            ->whereNull('jadwal_id')
            ->whereHas('siswa', fn($q) => $q->where('kelas_id', $user->kelas_id));

        $presensi = $this->filterPeriode($query, $periode, $bulan, $tahun)->orderBy('tanggal')->get();

        return $this->downloadFile(
            $request->format ?? 'excel',
            $presensi,
            'Rekap Presensi Kelas ' . ($user->kelas->nama_kelas ?? '-'),
            $this->subtitlePeriode($periode, $bulan, $tahun)
        );
    }

    public function rekapPerSiswa(Request $request)
    {
        $user = auth()->user();
        [$periode, $bulan, $tahun] = $this->parameterPeriode($request);

        $siswaList = Siswa::where('kelas_id', $user->kelas_id)
            ->where('status', 'aktif')->orderBy('nama_lengkap')->get();

        $presensiData = $this->filterPeriode(Presensi::whereNull('jadwal_id'), $periode, $bulan, $tahun)->get();

        $rekapSiswa = $this->hitungStatistik($siswaList, $presensiData);
        $namaKelas  = $user->kelas->nama_kelas ?? '-';
        $subtitle   = $this->subtitlePeriode($periode, $bulan, $tahun);

        return view('presensi.rekap-per-siswa', compact('rekapSiswa', 'namaKelas', 'periode', 'bulan', 'tahun', 'subtitle'));
    }

    public function detailSiswa(Request $request, $siswaId)
    {
        $siswa = Siswa::with('kelas')->findOrFail($siswaId);
        abort_if($siswa->kelas_id != auth()->user()->kelas_id, 403, 'Bukan siswa kelas Anda.');

        [$periode, $bulan, $tahun] = $this->parameterPeriode($request);

        $query    = Presensi::where('siswa_id', $siswaId)->whereNull('jadwal_id');
        $presensi = $this->filterPeriode($query, $periode, $bulan, $tahun)->orderBy('tanggal')->get();
        $subtitle = $this->subtitlePeriode($periode, $bulan, $tahun);

        $hadir = $presensi->where('status', 'Hadir')->count();
        $izin  = $presensi->where('status', 'Izin')->count();
        $sakit = $presensi->where('status', 'Sakit')->count();
        $alpha = $presensi->where('status', 'Alpha')->count();
        $total = $hadir + $izin + $sakit + $alpha;
        $persentase = $total > 0 ? round(($hadir / $total) * 100) : 0;

        return view('presensi.detail-siswa', compact(
            'siswa', 'presensi', 'hadir', 'izin', 'sakit', 'alpha',
            'total', 'persentase', 'periode', 'bulan', 'tahun', 'subtitle'
        ));
    }

    public function riwayatSiswaGuru(Request $request)
    {
        [$periode, $bulan, $tahun] = $this->parameterPeriode($request);
        $kelasId = $request->kelas_id;

        $kelasList = Kelas::whereIn('id', $this->kelasDiajar())
            ->orderBy('tingkat')->orderBy('nama_kelas')->get();

        $kelasIds = ($kelasId && $kelasList->contains('id', $kelasId))
            ? [$kelasId]
            : $kelasList->pluck('id')->toArray();

        $siswaList = Siswa::whereIn('kelas_id', $kelasIds)
            ->where('status', 'aktif')->orderBy('nama_lengkap')->get();

        $presensiData = $this->filterPeriode(Presensi::whereNull('jadwal_id'), $periode, $bulan, $tahun)->get();

        $rekapSiswa = $this->hitungStatistik($siswaList->load('kelas'), $presensiData);
        $subtitle   = $this->subtitlePeriode($periode, $bulan, $tahun);

        return view('presensi.riwayat-siswa-guru', compact(
            'rekapSiswa', 'kelasList', 'kelasId', 'periode', 'bulan', 'tahun', 'subtitle'
        ));
    }

    // =================== HELPER ===================
    private function kelasDiajar()
    {
        return JadwalPelajaran::where('guru_id', auth()->user()->guru_id)
            ->pluck('kelas_id')->unique();
    }

    private function parameterPeriode(Request $request): array
    {
        return [
            $request->periode ?? 'bulan',
            $request->bulan   ?? now()->month,
            $request->tahun   ?? now()->year,
        ];
    }

    private function hitungStatistik($siswaList, $presensiData)
    {
        return $siswaList->map(function ($siswa) use ($presensiData) {
            $p     = $presensiData->where('siswa_id', $siswa->id);
            $hadir = $p->where('status', 'Hadir')->count();
            $izin  = $p->where('status', 'Izin')->count();
            $sakit = $p->where('status', 'Sakit')->count();
            $alpha = $p->where('status', 'Alpha')->count();
            $total = $hadir + $izin + $sakit + $alpha;

            return [
                'siswa'      => $siswa,
                'hadir'      => $hadir,
                'izin'       => $izin,
                'sakit'      => $sakit,
                'alpha'      => $alpha,
                'total'      => $total,
                'persentase' => $total > 0 ? round(($hadir / $total) * 100) : 0,
            ];
        });
    }

    // Semester 1 (Ganjil) = Juli-Desember, Semester 2 (Genap) = Januari-Juni
    private function filterPeriode($query, $periode, $bulan, $tahun)
    {
        if ($periode === 'bulan') {
            $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        } elseif ($periode === 'semester1') {
            $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', '>=', 7);
        } elseif ($periode === 'semester2') {
            $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', '<=', 6);
        } elseif ($periode === 'tahunan') {
            $query->whereYear('tanggal', $tahun);
        }
        return $query;
    }

    private function subtitlePeriode($periode, $bulan, $tahun)
    {
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return match ($periode) {
            'bulan'     => 'Bulan ' . ($namaBulan[$bulan] ?? '') . ' ' . $tahun,
            'semester1' => 'Semester 1 Ganjil (Juli - Desember) ' . $tahun,
            'semester2' => 'Semester 2 Genap (Januari - Juni) ' . $tahun,
            'tahunan'   => 'Tahun ' . $tahun,
            default     => '',
        };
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

    private function euclideanDistance(array $a, array $b): float
    {
        $sum = 0;
        foreach ($a as $i => $v) {
            $sum += ($v - $b[$i]) ** 2;
        }
        return sqrt($sum);
    }
}