<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['guru', 'kelas'])
                     ->orderBy('role')
                     ->orderBy('name')
                     ->get();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        $guru  = Guru::orderBy('nama_lengkap')->get();
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('user.create', compact('guru', 'kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:admin,guru,walikelas',
            'guru_id'  => 'nullable|exists:guru,id',
            'kelas_id' => 'nullable|exists:kelas,id',
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'guru_id'  => $request->role !== 'admin' ? $request->guru_id  : null,
            'kelas_id' => $request->role === 'walikelas' ? $request->kelas_id : null,
        ]);

        return redirect()->route('user.index')
                         ->with('success', 'Akun berhasil dibuat!');
    }

    public function edit(User $user)
    {
        $guru  = Guru::orderBy('nama_lengkap')->get();
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('user.edit', compact('user', 'guru', 'kelas'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
            'role'     => 'required|in:admin,guru,walikelas',
            'guru_id'  => 'nullable|exists:guru,id',
            'kelas_id' => 'nullable|exists:kelas,id',
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'guru_id'  => $request->role !== 'admin' ? $request->guru_id  : null,
            'kelas_id' => $request->role === 'walikelas' ? $request->kelas_id : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')
                         ->with('success', 'Akun berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        $user->delete();
        return redirect()->route('user.index')
                         ->with('success', 'Akun berhasil dihapus!');
    }
}