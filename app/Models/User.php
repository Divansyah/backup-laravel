<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // Mengaktifkan fitur pembuatan token API
    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'role', 'nomor_induk'];

    protected $hidden = ['password', 'remember_token'];

    // Password otomatis diubah menjadi bentuk aman
    protected $casts = [
        'password' => 'hashed',
    ];

    // Mengambil semua laporan yang dibuat pengguna
    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }

    // Mengambil semua notifikasi milik pengguna
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    // Mengecek apakah pengguna adalah admin kampus
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Mengambil nama peran pengguna
    public function roleLabel(): string
    {
        return config('laporan.roles.'.$this->role, ucfirst((string) $this->role));
    }

    // Mengambil warna untuk tanda peran pengguna
    public function roleWarna(): string
    {
        return config('laporan.warna_role.'.$this->role, 'secondary');
    }

    // Menyiapkan data pengguna untuk dikirim melalui API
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