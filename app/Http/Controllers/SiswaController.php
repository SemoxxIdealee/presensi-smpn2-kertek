<?php

namespace App\Http\Controllers;

use App\Exports\TemplateSiswaExport;
use App\Imports\SiswaImport;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'  => 'required|string|max:100',
            'nisn'          => 'required|string|max:20|unique:siswa',
            'nis'           => 'nullable|string|max:20|unique:siswa',
            'kelas_id'      => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
            'foto_crop'     => 'nullable|string',
        ]);

        $data = $request->only(['nama_lengkap', 'nisn', 'nis', 'kelas_id', 'jenis_kelamin']);

        if ($request->filled('foto_crop')) {
            $data['foto'] = $this->simpanFoto($request->foto_crop);
        }

        Siswa::create($data);

        return redirect()->route('siswa.index')
                         ->with('success', 'Data siswa berhasil ditambahkan! Daftarkan wajahnya lewat menu Lihat Detail.');
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama_lengkap'  => 'required|string|max:100',
            'nisn'          => 'required|string|max:20|unique:siswa,nisn,' . $siswa->id,
            'nis'           => 'nullable|string|max:20|unique:siswa,nis,' . $siswa->id,
            'kelas_id'      => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        $data = $request->only(['nama_lengkap', 'nisn', 'nis', 'kelas_id', 'jenis_kelamin']);

        if ($request->filled('foto_crop')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $this->simpanFoto($request->foto_crop);
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diupdate!');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    // ===== FACE ID =====
    public function saveFace(Request $request, Siswa $siswa)
    {
        $request->validate(['face_descriptor' => 'required|string']);

        $desc = json_decode($request->face_descriptor);
        if (!is_array($desc) || count($desc) !== 128) {
            return response()->json(['success' => false, 'message' => 'Data wajah tidak valid.'], 422);
        }

        $siswa->update(['face_descriptor' => $request->face_descriptor]);

        return response()->json(['success' => true, 'message' => 'Data wajah berhasil disimpan!']);
    }

    // ===== IMPORT =====
    public function importForm()
    {
        return view('siswa.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:5120',
        ], [
            'file.required' => 'Pilih file Excel terlebih dahulu!',
            'file.mimes'    => 'File harus berformat .xlsx atau .xls!',
            'file.max'      => 'Ukuran file maksimal 5MB!',
        ]);

        $import = new SiswaImport();
        Excel::import($import, $request->file('file'));

        $pesan = "Berhasil import {$import->berhasil} siswa.";
        if ($import->gagal > 0) {
            $pesan .= " {$import->gagal} data gagal.";
        }

        return redirect()->route('siswa.index')
                         ->with('success', $pesan)
                         ->with('import_errors', $import->errors);
    }

    public function downloadTemplate()
    {
        return Excel::download(new TemplateSiswaExport(), 'template_import_siswa.xlsx');
    }

    // ===== ARSIP & NAIK KELAS =====
    public function arsip()
    {
        $siswa = Siswa::with('kelas')
                      ->whereIn('status', ['lulus', 'keluar'])
                      ->orderBy('status')->orderBy('nama_lengkap')->get();
        return view('siswa.arsip', compact('siswa'));
    }

    public function naikKelasForm()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('siswa.naik-kelas', compact('kelas'));
    }

    public function getSiswaByKelas(Request $request)
    {
        return response()->json(
            Siswa::where('kelas_id', $request->kelas_id)
                 ->where('status', 'aktif')
                 ->orderBy('nama_lengkap')
                 ->get(['id', 'nama_lengkap', 'nisn'])
        );
    }

    public function naikKelas(Request $request)
    {
        $request->validate([
            'kelas_tujuan_id' => 'required|exists:kelas,id',
            'siswa_ids'       => 'required|array|min:1',
            'siswa_ids.*'     => 'exists:siswa,id',
        ], [
            'siswa_ids.required' => 'Pilih minimal 1 siswa!',
        ]);

        $kelasTujuan = Kelas::find($request->kelas_tujuan_id);
        $jumlah = Siswa::whereIn('id', $request->siswa_ids)->update(['kelas_id' => $kelasTujuan->id]);

        return redirect()->route('siswa.index')
                         ->with('success', "{$jumlah} siswa berhasil dipindah ke {$kelasTujuan->nama_kelas}!");
    }

    public function updateStatus(Request $request, Siswa $siswa)
    {
        $request->validate([
            'status'            => 'required|in:aktif,lulus,keluar',
            'keterangan_status' => 'nullable|string|max:255',
            'tahun_lulus'       => 'nullable|integer|min:2000|max:2100',
        ]);

        $siswa->update([
            'status'            => $request->status,
            'keterangan_status' => $request->keterangan_status,
            'tahun_lulus'       => $request->status === 'lulus' ? $request->tahun_lulus : null,
        ]);

        return redirect()->back()->with('success', "Status {$siswa->nama_lengkap} berhasil diubah!");
    }

    public function kembalikanAktif(Siswa $siswa)
    {
        $siswa->update(['status' => 'aktif', 'keterangan_status' => null, 'tahun_lulus' => null]);

        return redirect()->route('siswa.arsip')
                         ->with('success', "{$siswa->nama_lengkap} berhasil dikembalikan ke daftar aktif!");
    }

    // ===== HELPER =====
    private function simpanFoto(string $base64): string
    {
        $image    = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64));
        $filename = 'foto_siswa/' . uniqid() . '.jpg';
        Storage::disk('public')->put($filename, $image);
        return $filename;
    }
}