<?php



return [


    'roles' => [
        'mahasiswa' => 'Mahasiswa',
        'staff' => 'Staff',
        'karyawan' => 'Karyawan',
        'admin' => 'Admin Kampus',
    ],


    'role_pendaftaran' => ['mahasiswa', 'staff', 'karyawan'],


    'warna_role' => [
        'admin' => 'dark',
        'mahasiswa' => 'primary',
        'staff' => 'info',
        'karyawan' => 'success',
    ],


    'kategori' => [
        'Fasilitas Gedung',
        'Listrik',
        'Air & Sanitasi',
        'Jaringan & Internet',
        'Perabot Ruangan',
        'Lainnya',
    ],


    'status' => [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ],


    'warna_status' => [
        'menunggu' => 'warning',
        'diproses' => 'info',
        'selesai' => 'success',
        'ditolak' => 'danger',
    ],

];
