<?php

/*
|--------------------------------------------------------------------------
| Pesan Validasi (Bahasa Indonesia)
|--------------------------------------------------------------------------
|
| File ini membuat pesan error validasi otomatis berbahasa Indonesia.
| Hanya aturan yang dipakai di aplikasi ini yang ditulis di sini.
| Contoh: ":attribute wajib diisi."
|
*/

return [

    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah digunakan, silakan pakai yang lain.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'in' => ':attribute yang dipilih tidak valid.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berekstensi: :values.',

    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max kilobyte.',
    ],

    'min' => [
        'string' => ':attribute minimal :min karakter.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Nama Kolom yang Lebih Ramah Dibaca
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'password',
        'password_confirmation' => 'konfirmasi password',
        'role' => 'peran',
        'nomor_induk' => 'nomor induk',
        'judul' => 'judul laporan',
        'kategori' => 'kategori',
        'lokasi' => 'lokasi',
        'deskripsi' => 'deskripsi',
        'foto' => 'foto',
        'status' => 'status',
        'tanggapan' => 'tanggapan',
    ],

];
