<?php
namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas',
            'tingkat'    => 'required|in:VII,VIII,IX',
        ]);

        Kelas::create($request->all());

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas berhasil ditambahkan!');
    }

public function edit(Kelas $kelas)
{
    return view('kelas.edit', compact('kelas'));
}

public function update(Request $request, Kelas $kelas)
{
    $request->validate([
        'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $kelas->id,
        'tingkat'    => 'required|in:VII,VIII,IX',
    ]);

    $kelas->update($request->all());

    return redirect()->route('kelas.index')
                     ->with('success', 'Kelas berhasil diupdate!');
}

public function destroy(Kelas $kelas)
{
    $kelas->delete();
    return redirect()->route('kelas.index')
                     ->with('success', 'Kelas berhasil dihapus!');
}
}