<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{

    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'role', 'nomor_induk'];

    protected $hidden = ['password', 'remember_token'];


    protected $casts = [
        'password' => 'hashed',
    ];


    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }


    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }


    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }


    public function roleLabel(): string
    {
        return config('laporan.roles.'.$this->role, ucfirst((string) $this->role));
    }


    public function roleWarna(): string
    {
        return config('laporan.warna_role.'.$this->role, 'secondary');
    }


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