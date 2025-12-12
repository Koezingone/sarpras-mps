<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mengubah nama tabel dari 'pegawais' menjadi 'pegawai'
        Schema::rename('pegawais', 'pegawai');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Mengembalikan nama tabel dari 'pegawai' menjadi 'pegawais'
        Schema::rename('pegawai', 'pegawais');
    }
};