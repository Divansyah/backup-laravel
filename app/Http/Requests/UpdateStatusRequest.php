<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Aturan untuk memeriksa data saat admin mengubah status dan memberi tanggapan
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