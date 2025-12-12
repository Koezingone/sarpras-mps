<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChecklistDetail extends Model
{
    use HasFactory;

    protected $table = 'checklist_details';

    // Sesuaikan dengan kolom di tabel 'checklist_details'
    protected $fillable = [
        'checklist_id', // Foreign Key
        'item_name',    // Nama bagian yg dicek (misal: "Oli Mesin")
        'status_code',  // Ö, -, X, N/A
    ];

    /**
     * Relasi balik ke Checklist (Header)
     */
    public function checklist()
    {
        return $this->belongsTo(Checklist::class, 'checklist_id');
    }
}
