<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Aturan untuk memeriksa data saat pengguna mendaftar akun
class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            // Pengguna tidak bisa mendaftar sebagai admin sendiri
            'role' => ['required', Rule::in(config('laporan.role_pendaftaran'))],
            'nomor_induk' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}