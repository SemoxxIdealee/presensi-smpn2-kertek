<?php
namespace App\Http\Controllers;

use App\Exports\TemplateSiswaExport;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Writer\PngWriter;

class SiswaController extends Controller
{
public function index()
{
    $siswa = Siswa::with('kelas')
                  ->where('status', 'aktif')
                  ->orderBy('nama_lengkap')
                  ->get();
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

        $data = $request->except('foto_crop');

        // Simpan foto crop
        if ($request->filled('foto_crop')) {
            $base64   = $request->foto_crop;
            $image    = str_replace('data:image/jpeg;base64,', '', $base64);
            $image    = base64_decode($image);
            $filename = 'foto_siswa/' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $image);
            $data['foto'] = $filename;
        }

        $siswa = Siswa::create($data);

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

        return redirect()->route('siswa.index')
                         ->with('success', 'Data siswa berhasil ditambahkan!');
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

        $data = $request->except('foto_crop');

        // Update foto crop
        if ($request->filled('foto_crop')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $base64   = $request->foto_crop;
            $image    = str_replace('data:image/jpeg;base64,', '', $base64);
            $image    = base64_decode($image);
            $filename = 'foto_siswa/' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $image);
            $data['foto'] = $filename;
        }

        // Regenerate QR Code jika NISN berubah
        if ($siswa->nisn !== $request->nisn) {
            if ($siswa->qr_code) {
                Storage::disk('public')->delete($siswa->qr_code);
            }
            $qrFilename = 'qrcodes/siswa_' . $siswa->id . '.png';
            $result = Builder::create()
                ->writer(new PngWriter())
                ->data($request->nisn)
                ->encoding(new Encoding('UTF-8'))
                ->size(300)
                ->margin(10)
                ->build();
            Storage::disk('public')->put($qrFilename, $result->getString());
            $data['qr_code'] = $qrFilename;
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')
                         ->with('success', 'Data siswa berhasil diupdate!');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto)    Storage::disk('public')->delete($siswa->foto);
        if ($siswa->qr_code) Storage::disk('public')->delete($siswa->qr_code);
        $siswa->delete();

        return redirect()->route('siswa.index')
                         ->with('success', 'Data siswa berhasil dihapus!');
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    public function downloadQr(Siswa $siswa)
    {
        if (!$siswa->qr_code) {
            return back()->with('error', 'QR Code belum tersedia!');
        }

        $path = storage_path('app/public/' . $siswa->qr_code);

        if (!file_exists($path)) {
            return back()->with('error', 'File QR Code tidak ditemukan!');
        }

        $filename = 'QR_' . $siswa->nisn . '_' . str_replace(' ', '_', $siswa->nama_lengkap) . '.png';

        return response()->download($path, $filename);
    }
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
// Halaman arsip siswa lulus/keluar
public function arsip()
{
    $siswa = Siswa::with('kelas')
                  ->whereIn('status', ['lulus', 'keluar'])
                  ->orderBy('status')
                  ->orderBy('nama_lengkap')
                  ->get();
    return view('siswa.arsip', compact('siswa'));
}

// Form naik kelas massal
public function naikKelasForm()
{
    $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
    return view('siswa.naik-kelas', compact('kelas'));
}

// Ambil siswa berdasarkan kelas (AJAX)
public function getSiswaByKelas(Request $request)
{
    $siswa = Siswa::where('kelas_id', $request->kelas_id)
                  ->where('status', 'aktif')
                  ->orderBy('nama_lengkap')
                  ->get(['id', 'nama_lengkap', 'nisn']);
    return response()->json($siswa);
}

// Proses naik kelas massal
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
    $jumlah      = 0;

    foreach ($request->siswa_ids as $id) {
        $siswa = Siswa::find($id);
        if ($siswa) {
            $siswa->update(['kelas_id' => $request->kelas_tujuan_id]);
            $jumlah++;
        }
    }

    return redirect()->route('siswa.index')
                     ->with('success', "{$jumlah} siswa berhasil dipindah ke {$kelasTujuan->nama_kelas}!");
}

// Update status siswa (lulus/keluar)
public function updateStatus(Request $request, Siswa $siswa)
{
    $request->validate([
        'status'             => 'required|in:aktif,lulus,keluar',
        'keterangan_status'  => 'nullable|string|max:255',
        'tahun_lulus'        => 'nullable|integer|min:2000|max:2100',
    ]);

    $siswa->update([
        'status'            => $request->status,
        'keterangan_status' => $request->keterangan_status,
        'tahun_lulus'       => $request->status === 'lulus' ? $request->tahun_lulus : null,
    ]);

    return redirect()->back()
                     ->with('success', "Status {$siswa->nama_lengkap} berhasil diubah!");
}

// Kembalikan siswa dari arsip ke aktif
public function kembalikanAktif(Siswa $siswa)
{
    $siswa->update([
        'status'            => 'aktif',
        'keterangan_status' => null,
        'tahun_lulus'       => null,
    ]);

    return redirect()->route('siswa.arsip')
                     ->with('success', "{$siswa->nama_lengkap} berhasil dikembalikan ke daftar aktif!");
}
public function saveFace(Request $request, Siswa $siswa)
{
    $request->validate([
        'face_descriptor' => 'required|string',
    ]);

    $siswa->update([
        'face_descriptor' => $request->face_descriptor
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Data wajah berhasil disimpan!'
    ]);
}
}