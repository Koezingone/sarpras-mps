<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sarpras extends Model
{
    use HasFactory;

    protected $table = 'sarpras';

    // Sesuaikan dengan kolom di tabel 'sarpras' pada file SQL Anda
    protected $fillable = [
        'kode_qr',      // Penting untuk scan
        'nama_aset',
        'lokasi',
        'tipe_sarpras', // Pompa/Tangki/Meter/Genset
        'koordinat_x', // Tambahan baru
        'koordinat_y', // Tambahan baru
    ];

    /**
     * Relasi ke Checklists
     * Satu barang bisa punya banyak riwayat pengecekan
     */
    public function checklists()
    {
        return $this->hasMany(Checklist::class, 'sarpras_id');
    }
}
