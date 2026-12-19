<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Aturan validasi form login (dipakai web & API)
class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
