<?php
namespace App\Http\Controllers;

use App\Imports\GuruImport;
use App\Exports\TemplateGuruExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::orderBy('nama_lengkap')->get();
        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'   => 'required|string|max:100',
            'nip'            => 'nullable|string|max:30|unique:guru',
            'mata_pelajaran' => 'required|string|max:100',
            'no_hp'          => 'nullable|string|max:15',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_guru', 'public');
        }

        Guru::create($data);

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

public function update(Request $request, Guru $guru)
{
    $request->validate([
        'nama_lengkap'   => 'required|string|max:100',
        'nip'            => 'nullable|string|max:30|unique:guru,nip,' . $guru->id,
        'mata_pelajaran' => 'required|string|max:100',
        'no_hp'          => 'nullable|string|max:15',
    ]);

    $data = $request->except(['foto_crop']);

    if ($request->filled('foto_crop')) {
        if ($guru->foto) {
            \Storage::disk('public')->delete($guru->foto);
        }
        $base64   = $request->foto_crop;
        $image    = str_replace('data:image/jpeg;base64,', '', $base64);
        $image    = base64_decode($image);
        $filename = 'foto_guru/' . uniqid() . '.jpg';
        \Storage::disk('public')->put($filename, $image);
        $data['foto'] = $filename;
    }

    $guru->update($data);

    return redirect()->route('guru.index')
                     ->with('success', 'Data guru berhasil diupdate!');
}
    public function destroy(Guru $guru)
    {
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }
        $guru->delete();

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil dihapus!');
    }
    public function importForm()
{
    return view('guru.import');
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

    $import = new GuruImport();
    Excel::import($import, $request->file('file'));

    $pesan = "Berhasil import {$import->berhasil} guru.";
    if ($import->gagal > 0) {
        $pesan .= " {$import->gagal} data gagal.";
    }

    return redirect()->route('guru.index')
                     ->with('success', $pesan)
                     ->with('import_errors', $import->errors);
}

public function downloadTemplate()
{
    return Excel::download(new TemplateGuruExport(), 'template_import_guru.xlsx');
}
public function show(Guru $guru)
{
    $jadwal = $guru->jadwal()
                   ->with('kelas')
                   ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                   ->orderBy('jam_mulai')
                   ->get();

    // Hitung total jam mengajar per minggu
    $totalMenit = 0;
    foreach ($jadwal as $j) {
        $mulai    = \Carbon\Carbon::parse($j->jam_mulai);
        $selesai  = \Carbon\Carbon::parse($j->jam_selesai);
        $totalMenit += $mulai->diffInMinutes($selesai);
    }
    $totalJam = floor($totalMenit / 60);
    $sisaMenit = $totalMenit % 60;

    return view('guru.show', compact('guru', 'jadwal', 'totalJam', 'sisaMenit'));
}
}