<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Isi database dengan akun demo dan beberapa contoh laporan.
     *
     * Jalankan dengan: php artisan db:seed
     */
    public function run(): void
    {
        // =========================================================
        // 1. Akun demo
        // =========================================================
        // Password semua akun demo: "password"
        // (otomatis di-hash oleh cast 'hashed' di model User)

        $admin = User::updateOrCreate(
            ['email' => 'admin@kampus.test'],
            [
                'name' => 'Admin Kampus',
                'password' => 'password',
                'role' => 'admin',
                'nomor_induk' => 'ADM001',
            ]
        );

        $mahasiswa = User::updateOrCreate(
            ['email' => 'mahasiswa@kampus.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password',
                'role' => 'mahasiswa',
                'nomor_induk' => '22100123',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@kampus.test'],
            [
                'name' => 'Siti Aminah',
                'password' => 'password',
                'role' => 'staff',
                'nomor_induk' => 'STF001',
            ]
        );

        $karyawan = User::updateOrCreate(
            ['email' => 'karyawan@kampus.test'],
            [
                'name' => 'Andi Pratama',
                'password' => 'password',
                'role' => 'karyawan',
                'nomor_induk' => 'KRY001',
            ]
        );

        // =========================================================
        // 2. Contoh laporan dengan berbagai status
        // =========================================================

        $contohLaporan = [
            [
                'user_id' => $mahasiswa->id,
                'judul' => 'Lampu ruang kelas A201 mati',
                'kategori' => 'Listrik',
                'lokasi' => 'Gedung A, Lantai 2, Ruang A201',
                'deskripsi' => 'Sejak kemarin dua lampu di ruang A201 tidak menyala sehingga ruangan menjadi gelap saat siang hari.',
                'status' => 'menunggu',
                'tanggapan' => null,
            ],
            [
                'user_id' => $staff->id,
                'judul' => 'AC ruang dosen tidak dingin',
                'kategori' => 'Fasilitas Gedung',
                'lokasi' => 'Gedung B, Lantai 1, Ruang Dosen',
                'deskripsi' => 'AC menyala tetapi udara yang keluar tidak dingin dan terdengar suara berdecit.',
                'status' => 'diproses',
                'tanggapan' => 'Terima kasih atas laporannya. Tim teknisi sudah dijadwalkan untuk pengecekan pada hari kerja berikutnya.',
            ],
            [
                'user_id' => $karyawan->id,
                'judul' => 'Keran toilet barat bocor',
                'kategori' => 'Air & Sanitasi',
                'lokasi' => 'Gedung C, Lantai 1, Toilet Barat',
                'deskripsi' => 'Keran air pada wastafel kedua terus menetes meskipun sudah ditutup rapat.',
                'status' => 'selesai',
                'tanggapan' => 'Keran sudah diganti oleh petugas. Terima kasih sudah melapor.',
            ],
            [
                'user_id' => $mahasiswa->id,
                'judul' => 'Lampu lorong Gedung C mati',
                'kategori' => 'Listrik',
                'lokasi' => 'Gedung C, Lantai 3, Lorong',
                'deskripsi' => 'Lampu lorong di lantai 3 tidak menyala saat saya lewat sore hari.',
                'status' => 'ditolak',
                'tanggapan' => 'Setelah dicek petugas, lampu dalam kondisi baik dan hanya menggunakan sensor gerak. Laporan ditutup.',
            ],
            [
                'user_id' => $staff->id,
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
                [
                    'user_id' => $data['user_id'],
                    'judul' => $data['judul'],
                ],
                $data
            );
        }
    }
}
