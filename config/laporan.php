<?php

// Semua daftar yang sering diubah dikumpulkan di file ini (peran, kategori, status, warna).

return [

    // Peran (role) pengguna yang ada di sistem
    'roles' => [
        'mahasiswa' => 'Mahasiswa',
        'staff' => 'Staff',
        'karyawan' => 'Karyawan',
        'admin' => 'Admin Kampus',
    ],

    // Peran yang boleh mendaftar sendiri (admin hanya dibuat lewat seeder / database)
    'role_pendaftaran' => ['mahasiswa', 'staff', 'karyawan'],

    // Warna badge Bootstrap untuk setiap peran
    'warna_role' => [
        'admin' => 'dark',
        'mahasiswa' => 'primary',
        'staff' => 'info',
        'karyawan' => 'success',
    ],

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
