<?php

// database/factories/PegawaiFactory.php

namespace Database\Factories;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PegawaiFactory extends Factory
{
    protected $model = Pegawai::class;

    public function definition(): array
    {
        return [
            'nip' => $this->faker->unique()->randomNumber(5),
            'nama' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // Password default: 'password'
            'role' => 'Pegawai Lapangan', // Default role
            'remember_token' => Str::random(10),
        ];
    }
}