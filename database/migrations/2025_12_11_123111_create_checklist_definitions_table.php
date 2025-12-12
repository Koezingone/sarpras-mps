<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('checklist_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('tipe_sarpras'); // Contoh: Pompa, Genset
            $table->string('deskripsi'); // Pertanyaannya
            $table->enum('frekuensi', ['Harian', 'Mingguan', 'Bulanan']); // Kapan munculnya
            $table->boolean('requires_input')->default(false); // Butuh input angka?
            $table->string('unit')->nullable(); // Satuan: RPM, Volt, %
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklist_definitions');
    }
};
