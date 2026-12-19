<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Isi database dengan akun demo dan beberapa contoh laporan.
    // Jalankan dengan: php artisan db:seed
    public function run(): void
    {
        // 1. Akun demo (password semua akun: "password")
        // Format: 'kunci' => [nama, email, role, nomor_induk]
        $akunDemo = [
            'admin' => ['Admin Kampus', 'admin@kampus.test', 'admin', 'ADM001'],
            'mahasiswa' => ['Budi Santoso', 'mahasiswa@kampus.test', 'mahasiswa', '22100123'],
            'staff' => ['Siti Aminah', 'staff@kampus.test', 'staff', 'STF001'],
            'karyawan' => ['Andi Pratama', 'karyawan@kampus.test', 'karyawan', 'KRY001'],
        ];

        $users = [];

        foreach ($akunDemo as $kunci => [$name, $email, $role, $nomorInduk]) {
            $users[$kunci] = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'role' => $role, 'nomor_induk' => $nomorInduk]
            );
        }

        // 2. Contoh laporan dengan berbagai status
        $contohLaporan = [
            [
                'user_id' => $users['mahasiswa']->id,
                'judul' => 'Lampu ruang kelas A201 mati',
                'kategori' => 'Listrik',
                'lokasi' => 'Gedung A, Lantai 2, Ruang A201',
                'deskripsi' => 'Sejak kemarin dua lampu di ruang A201 tidak menyala sehingga ruangan menjadi gelap saat siang hari.',
                'status' => 'menunggu',
                'tanggapan' => null,
            ],
            [
                'user_id' => $users['staff']->id,
                'judul' => 'AC ruang dosen tidak dingin',
                'kategori' => 'Fasilitas Gedung',
                'lokasi' => 'Gedung B, Lantai 1, Ruang Dosen',
                'deskripsi' => 'AC menyala tetapi udara yang keluar tidak dingin dan terdengar suara berdecit.',
                'status' => 'diproses',
                'tanggapan' => 'Terima kasih atas laporannya. Tim teknisi sudah dijadwalkan untuk pengecekan pada hari kerja berikutnya.',
            ],
            [
                'user_id' => $users['karyawan']->id,
                'judul' => 'Keran toilet barat bocor',
                'kategori' => 'Air & Sanitasi',
                'lokasi' => 'Gedung C, Lantai 1, Toilet Barat',
                'deskripsi' => 'Keran air pada wastafel kedua terus menetes meskipun sudah ditutup rapat.',
                'status' => 'selesai',
                'tanggapan' => 'Keran sudah diganti oleh petugas. Terima kasih sudah melapor.',
            ],
            [
                'user_id' => $users['mahasiswa']->id,
                'judul' => 'Lampu lorong Gedung C mati',
                'kategori' => 'Listrik',
                'lokasi' => 'Gedung C, Lantai 3, Lorong',
                'deskripsi' => 'Lampu lorong di lantai 3 tidak menyala saat saya lewat sore hari.',
                'status' => 'ditolak',
                'tanggapan' => 'Setelah dicek petugas, lampu dalam kondisi baik dan hanya menggunakan sensor gerak. Laporan ditutup.',
            ],
            [
                'user_id' => $users['staff']->id,
                'judul' => 'Stop kontak laboratorium komputer longgar',
                'kategori' => 'Listrik',
                'lokasi' => 'Gedung D, Lantai 2, Laboratorium Komputer 2',
                'deskripsi' => 'Salah satu stop kontak di meja nomor 5 terasa longgar saat colokan ditarik, dikhawatirkan berbahaya.',
                'status' => 'menunggu',
                'tanggapan' => null,
            ],
        ];

        foreach ($contohLaporan as $data) {
            Laporan::updateOrCreate(
                ['user_id' => $data['user_id'], 'judul' => $data['judul']],
                $data
            );
        }
    }
}
