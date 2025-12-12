<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pegawai extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Tentukan nama tabel database secara eksplisit (setelah rename dari 'pegawais').
     * @var string
     */
    protected $table = 'pegawai';

    /**
     * The attributes that are mass assignable.
     * @var array<int, string>
     */
    protected $fillable = [
        'nip',      // Sesuai SQL
        'nama',     // Sesuai SQL
        'email',    // Sesuai SQL
        'password', // Sesuai SQL
        'role',     // Sesuai SQL (Enum: Pegawai Lapangan/Supervisor)
    ];

    /**
     * The attributes that should be hidden for serialization.
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function checklists()
    {
        return $this->hasMany(Checklist::class, 'pegawai_id');
    }
}
