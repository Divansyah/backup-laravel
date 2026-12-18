<?php

/*
|--------------------------------------------------------------------------
| Pengaturan Sistem Pelaporan
|--------------------------------------------------------------------------
|
| Semua daftar yang sering diubah dikumpulkan di file ini supaya mudah
| ditemukan. Contoh: menambah kategori kerusakan atau mengubah nama status.
|
*/

return [

    // Peran (role) pengguna yang ada di sistem
    'roles' => [
        'mahasiswa' => 'Mahasiswa',
        'staff' => 'Staff',
        'karyawan' => 'Karyawan',
        'admin' => 'Admin Kampus',
    ],

    // Peran yang boleh mendaftar sendiri lewat halaman register
    // (admin hanya dibuat lewat seeder / database)
    'role_pendaftaran' => ['mahasiswa', 'staff', 'karyawan'],

    // Kategori kerusakan yang bisa dipilih saat membuat laporan
    'kategori' => [
        'Fasilitas Gedung',
        'Listrik',
        'Air & Sanitasi',
        'Jaringan & Internet',
        'Perabot Ruangan',
        'Lainnya',
    ],

    // Status laporan dan label yang ditampilkan
    'status' => [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ],

    // Warna badge Bootstrap untuk setiap status
    'warna_status' => [
        'menunggu' => 'warning',
        'diproses' => 'info',
        'selesai' => 'success',
        'ditolak' => 'danger',
    ],

];
