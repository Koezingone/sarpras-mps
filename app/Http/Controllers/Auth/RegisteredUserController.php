<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pegawai; // <--- PERUBAHAN: Menggunakan Model Pegawai
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            // Validasi email sekarang menggunakan Model Pegawai
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Pegawai::class], 
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // Catatan: Anda perlu menambahkan validasi NIP di sini jika NIP ada di form
        ]);

        // PERUBAHAN: Menggunakan Pegawai::create() dan menambahkan field kustom
        $user = Pegawai::create([
            'nip' => $request->nip ?? 'REG-' . time(), // NIP sementara jika belum ada di form
            'nama' => $request->name, // Mapping 'name' dari form ke 'nama' di DB
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Pegawai Lapangan', // Role default saat registrasi
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}