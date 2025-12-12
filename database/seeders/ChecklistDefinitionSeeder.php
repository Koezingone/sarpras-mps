<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChecklistDefinition;

class ChecklistDefinitionSeeder extends Seeder
{
    public function run()
    {
        // 1. POMPA
        $pompa = [
            ['frekuensi' => 'Harian', 'deskripsi' => 'Lakukan inspeksi visual dan perbaiki kalau ada rembesan'],
            ['frekuensi' => 'Harian', 'deskripsi' => 'Visual cek kondisi baut pondasi'],
            ['frekuensi' => 'Harian', 'deskripsi' => 'Periksa tingkat noise (kebisingan)'],
            ['frekuensi' => 'Harian', 'deskripsi' => 'Catat putaran motor (rpm)', 'requires_input' => true, 'unit' => 'RPM'],
            ['frekuensi' => 'Mingguan', 'deskripsi' => 'Periksa kondisi di sekitar kopling (gram/karet aus)'],
            ['frekuensi' => 'Mingguan', 'deskripsi' => 'Lakukan pengukuran vibrasi', 'requires_input' => true, 'unit' => 'mm/s'],
            ['frekuensi' => 'Bulanan', 'deskripsi' => 'Cek kondisi strainer dan bersihkan bila kotor'],
        ];
        $this->insertData('Pompa', $pompa);

        // 2. GENSET
        $genset = [
            ['frekuensi' => 'Harian', 'deskripsi' => 'Start engine setiap hari 15 menit'],
            ['frekuensi' => 'Harian', 'deskripsi' => 'Check level fuel tank', 'requires_input' => true, 'unit' => '%'],
            ['frekuensi' => 'Harian', 'deskripsi' => 'Check tegangan accu', 'requires_input' => true, 'unit' => 'Volt'],
            ['frekuensi' => 'Harian', 'deskripsi' => 'Visual cek level air radiator dan oli'],
            ['frekuensi' => 'Bulanan', 'deskripsi' => 'Bersihkan fuel filter dan air filter'],
        ];
        $this->insertData('Genset', $genset);

        // 3. TANGKI
        $tangki = [
            ['frekuensi' => 'Harian', 'deskripsi' => 'Sounding air setiap hari dan drain jika ada air'],
            ['frekuensi' => 'Mingguan', 'deskripsi' => 'Bersihkan Free Vent / Breather Valve'],
            ['frekuensi' => 'Mingguan', 'deskripsi' => 'Visual kondisi eksternal tanki'],
            ['frekuensi' => 'Bulanan', 'deskripsi' => 'Earthing bosses (grounding system)'],
        ];
        $this->insertData('Tangki', $tangki);
    }

    private function insertData($tipe, $items)
    {
        foreach ($items as $item) {
            ChecklistDefinition::create([
                'tipe_sarpras' => $tipe,
                'deskripsi' => $item['deskripsi'],
                'frekuensi' => $item['frekuensi'],
                'requires_input' => $item['requires_input'] ?? false,
                'unit' => $item['unit'] ?? null,
            ]);
        }
    }
}
