<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // Supaya pengguna bisa membuat token API (createToken)
    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'role', 'nomor_induk'];

    protected $hidden = ['password', 'remember_token'];

    // Password otomatis di-hash
    protected $casts = [
        'password' => 'hashed',
    ];

    // Semua laporan yang dibuat pengguna ini
    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }

    // Semua notifikasi yang diterima pengguna ini
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    // Apakah pengguna ini admin kampus?
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Nama peran yang enak dibaca, contoh: "Mahasiswa"
    public function roleLabel(): string
    {
        return config('laporan.roles.'.$this->role, ucfirst((string) $this->role));
    }

    // Warna badge Bootstrap untuk peran pengguna
    public function roleWarna(): string
    {
        return config('laporan.warna_role.'.$this->role, 'secondary');
    }

    // Bentuk data pengguna untuk respons JSON (API)
    public function dataApi(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'role_label' => $this->roleLabel(),
            'nomor_induk' => $this->nomor_induk,
        ];
    }
}
