<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileGuruController extends Controller
{
public function index()
{
    $user  = auth()->user();
    $guru  = $user->guru;
    $jadwal = $guru->jadwal()
                   ->with('kelas')
                   ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                   ->orderBy('jam_mulai')
                   ->get();

    $totalMenit = 0;
    foreach ($jadwal as $j) {
        $mulai   = \Carbon\Carbon::parse($j->jam_mulai);
        $selesai = \Carbon\Carbon::parse($j->jam_selesai);
        $totalMenit += $mulai->diffInMinutes($selesai);
    }
    $totalJam  = floor($totalMenit / 60);
    $sisaMenit = $totalMenit % 60;

    return view('profile.index', compact('user', 'guru', 'jadwal', 'totalJam', 'sisaMenit'));
}

    public function update(Request $request)
    {
        $user = auth()->user();
        $guru = $user->guru;

        $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'required|email|unique:users,email,' . $user->id,
            'password'         => 'nullable|min:6|confirmed',
            'nama_lengkap'     => 'required|string|max:100',
            'nip'              => 'nullable|string|max:30|unique:guru,nip,' . $guru->id,
            'mata_pelajaran'   => 'required|string|max:100',
            'no_hp'            => 'nullable|string|max:15',
        ]);

        // Update user
        $user->name  = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Update data guru
        $dataGuru = [
            'nama_lengkap'   => $request->nama_lengkap,
            'nip'            => $request->nip,
            'mata_pelajaran' => $request->mata_pelajaran,
            'no_hp'          => $request->no_hp,
        ];

        // Update foto crop
        if ($request->filled('foto_crop')) {
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $base64   = $request->foto_crop;
            $image    = str_replace('data:image/jpeg;base64,', '', $base64);
            $image    = base64_decode($image);
            $filename = 'foto_guru/' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $image);
            $dataGuru['foto'] = $filename;
        }

        $guru->update($dataGuru);

        return redirect()->route('profile.index')
                         ->with('success', 'Profile berhasil diupdate!');
    }

}