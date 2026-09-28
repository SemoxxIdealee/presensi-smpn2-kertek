<?php
namespace App\Http\Controllers;

use App\Imports\JadwalImport;
use App\Exports\TemplateJadwalExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = JadwalPelajaran::with(['kelas', 'guru'])
                    ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                    ->orderBy('jam_mulai')
                    ->get();
        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $guru  = Guru::orderBy('nama_lengkap')->get();
        return view('jadwal.create', compact('kelas', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'       => 'required|exists:kelas,id',
            'guru_id'        => 'required|exists:guru,id',
            'mata_pelajaran' => 'required|string|max:100',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
        ], [
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai!',
        ]);

        JadwalPelajaran::create($request->all());

        return redirect()->route('jadwal.index')
                         ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit(JadwalPelajaran $jadwal)
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $guru  = Guru::orderBy('nama_lengkap')->get();
        return view('jadwal.edit', compact('jadwal', 'kelas', 'guru'));
    }

    public function update(Request $request, JadwalPelajaran $jadwal)
    {
        $request->validate([
            'kelas_id'       => 'required|exists:kelas,id',
            'guru_id'        => 'required|exists:guru,id',
            'mata_pelajaran' => 'required|string|max:100',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
        ], [
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai!',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')
                         ->with('success', 'Jadwal berhasil diupdate!');
    }

    public function destroy(JadwalPelajaran $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')
                         ->with('success', 'Jadwal berhasil dihapus!');
    }
    public function importForm()
{
    return view('jadwal.import');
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

    $import = new JadwalImport();
    Excel::import($import, $request->file('file'));

    $pesan = "Berhasil import {$import->berhasil} jadwal.";
    if ($import->gagal > 0) {
        $pesan .= " {$import->gagal} data gagal.";
    }

    return redirect()->route('jadwal.index')
                     ->with('success', $pesan)
                     ->with('import_errors', $import->errors);
}

public function downloadTemplate()
{
    return Excel::download(new TemplateJadwalExport(), 'template_import_jadwal.xlsx');
}
}