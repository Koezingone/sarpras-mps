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
        Schema::create('checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sarpras_id')->constrained('sarpras');
            $table->foreignId('pegawai_id')->constrained('pegawais'); // Menggunakan tabel Pegawai
            $table->string('jenis_cek'); // Ubah jadi string agar fleksibel
            $table->date('tanggal_cek');
            $table->text('keterangan_umum')->nullable();
            $table->string('foto_bukti');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklists');
    }
};
