<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil PegawaiSeeder untuk membuat akun Supervisor dan Pegawai Lapangan
        $this->call(PegawaiSeeder::class);
    }
}