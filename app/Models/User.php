<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // Kolom yang boleh diisi lewat User::create([...]) / $user->update([...])
    protected $fillable = ['name', 'email', 'password', 'role', 'nomor_induk'];

    // Kolom yang disembunyikan saat model diubah menjadi array/JSON
    protected $hidden = ['password', 'remember_token'];

    // Konversi tipe data kolom (password otomatis di-hash)
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Semua laporan yang dibuat oleh pengguna ini.
     */
    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }

    /**
     * Apakah pengguna ini admin kampus?
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Nama peran yang enak dibaca, contoh: "Mahasiswa".
     */
    public function roleLabel(): string
    {
        return config('laporan.roles.'.$this->role, ucfirst((string) $this->role));
    }

    /**
     * Warna badge Bootstrap untuk peran pengguna.
     */
    public function roleWarna(): string
    {
        return match ($this->role) {
            'admin' => 'dark',
            'mahasiswa' => 'primary',
            'staff' => 'info',
            'karyawan' => 'success',
            default => 'secondary',
        };
    }
}
