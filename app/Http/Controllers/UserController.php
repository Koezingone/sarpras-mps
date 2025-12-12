<?php

namespace App\Http\Controllers;

use App\Models\Pegawai; // <--- GANTI USER JADI PEGAWAI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Tampilkan semua user (pegawai)
     */
    public function index()
    {
        // Ambil semua data pegawai, urutkan dari yang terbaru
        $users = Pegawai::latest()->get();
        return view('kelola-user.index', compact('users'));
    }

    /**
     * Tampilkan form tambah user
     */
    public function create()
    {
        return view('kelola-user.create');
    }

    /**
     * Simpan user baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            // Validasi unik ke tabel 'pegawai', bukan 'users'
            'nip'      => ['required', 'string', 'max:20', 'unique:pegawai'],
            'nama'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:pegawai'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:Admin,Supervisor,Pegawai Lapangan'],
        ]);

        Pegawai::create([
            'nip'      => $request->nip,
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('kelola-user.index')->with('success', 'Pegawai berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit
     */
    public function edit($id)
    {
        $user = Pegawai::findOrFail($id);
        return view('kelola-user.edit', compact('user'));
    }

    /**
     * Update data user
     */
    public function update(Request $request, $id)
    {
        $user = Pegawai::findOrFail($id);

        $request->validate([
            // Validasi unik ke tabel 'pegawai', abaikan ID saat ini
            'nip'   => ['required', 'string', 'max:20', 'unique:pegawai,nip,' . $id],
            'nama'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pegawai,email,' . $id],
            'role' => ['required', 'in:Admin,Supervisor,Pegawai Lapangan'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $userData = [
            'nip'   => $request->nip,
            'nama'  => $request->nama,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        // Hanya update password jika input password diisi
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('kelola-user.index')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    /**
     * Hapus user
     */
    public function destroy($id)
    {
        $user = Pegawai::findOrFail($id);

        // Mencegah menghapus diri sendiri yang sedang login
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->route('kelola-user.index')->with('success', 'Pegawai berhasil dihapus.');
    }

    
}
