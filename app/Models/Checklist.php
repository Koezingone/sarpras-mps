<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika bukan default 'checklists' (ini opsional jika Anda menggunakan default)
    // protected $table = 'checklists'; 

    /**
     * Tentukan field yang bisa diisi (mass assignable) agar Controller bisa menyimpan data.
     * Ini penting saat Anda mulai menyimpan data dari formulir.
     */
    protected $fillable = [
        'sarpras_id',
        'pegawai_id',
        'jenis_cek',
        'tanggal_cek',
        'keterangan_umum',
        'foto_bukti',
    ];

    // --- RELASI MODEL ---

    /**
     * Relasi ke Pegawai: Satu Checklist dilakukan oleh satu Pegawai.
     */
    public function pegawai()
    {
        // Mendefinisikan relasi Many-to-One: belongsTo
        return $this->belongsTo(Pegawai::class, 'pegawai_id', 'id');
    }

    /**
     * Relasi ke Sarpras: Satu Checklist dibuat untuk satu Aset Sarpras.
     */
    public function sarpras()
    {
        return $this->belongsTo(Sarpras::class, 'sarpras_id', 'id');
    }
    
    /**
     * Relasi ke ChecklistDetail: Satu Checklist memiliki banyak baris detail item.
     */

    public function details()
    {
        return $this->hasMany(ChecklistDetail::class, 'checklist_id');
    }
}