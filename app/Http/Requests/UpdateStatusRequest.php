<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Aturan validasi ubah status & tanggapan oleh admin (dipakai web & API)
class UpdateStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(config('laporan.status')))],
            'tanggapan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
