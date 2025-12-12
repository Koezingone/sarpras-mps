<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SarprasSeeder extends Seeder
{
    public function run()
    {
        // 1. GENERATE POMPA (1 sampai 21)
        for ($i = 1; $i <= 21; $i++) {
            // Format angka jadi 2 digit (01, 02, ... 21)
            $no = str_pad($i, 2, '0', STR_PAD_LEFT); 
            
            DB::table('sarpras')->updateOrInsert(
                ['kode_qr' => "POMPA-$no"], // Cek jika ada, jangan duplikat
                [
                    'nama_aset' => "Pompa Product $i",
                    'lokasi' => 'Area Pompa Utama',
                    'tipe_sarpras' => 'Pompa',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }

        // 2. GENERATE TANGKI (1 sampai 19)
        for ($i = 1; $i <= 19; $i++) {
            $no = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            DB::table('sarpras')->updateOrInsert(
                ['kode_qr' => "TANGKI-$no"],
                [
                    'nama_aset' => "Tangki Timbun T-$i",
                    'lokasi' => 'Area Tangki',
                    'tipe_sarpras' => 'Tangki',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }

        // 3. GENERATE METER ARUS (1 sampai 15)
        for ($i = 1; $i <= 15; $i++) {
            $no = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            DB::table('sarpras')->updateOrInsert(
                ['kode_qr' => "METER-$no"],
                [
                    'nama_aset' => "Meter Arus MA-$i",
                    'lokasi' => 'Filling Shed',
                    'tipe_sarpras' => 'Meter',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }

        // 4. GENERATE GENSET (Cuma 1)
        DB::table('sarpras')->updateOrInsert(
            ['kode_qr' => "GENSET-01"],
            [
                'nama_aset' => "Genset Backup Utama",
                'lokasi' => 'Ruang Power',
                'tipe_sarpras' => 'Genset',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        );
    }
}