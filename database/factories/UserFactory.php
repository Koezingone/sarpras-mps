<?php

// database/seeders/PegawaiSeeder.php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Supervisor
        Pegawai::create([
            'nip' => 'ADM001',
            'nama' => 'Supervisor Utama',
            'email' => 'supervisor@sarpras.com',
            'password' => Hash::make('password'), // password: password
            'role' => 'Supervisor',
        ]);

        // 2. Akun Pegawai Lapangan
        Pegawai::create([
            'nip' => 'OPR001',
            'nama' => 'Budi Pegawai Lapangan',
            'email' => 'pegawai@sarpras.com',
            'password' => Hash::make('password'), // password: password
            'role' => 'Pegawai Lapangan',
        ]);

        // Opsional: Buat 10 Pegawai Lapangan tambahan menggunakan factory
        Pegawai::factory(10)->create();
    }
}