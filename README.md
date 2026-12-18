# SILAPOR — Sistem Pelaporan Kerusakan Kampus

Sistem pelaporan kerusakan fasilitas kampus berbasis website yang **sederhana** dan dibuat agar mudah dipahami serta dimodifikasi oleh pemula.

Sistem ini **hanya** mencakup:
- Pelaporan kerusakan oleh **mahasiswa, staff, dan karyawan**.
- Pengecekan status laporan oleh pelapor.
- Pengelolaan laporan oleh **Admin Kampus** (pihak kampus): melihat laporan, mengubah status, dan memberi tanggapan.

Tidak ada proses perbaikan online, transaksi, maupun fitur berbasis kecerdasan buatan (AI).

---

## Fitur

### Mahasiswa / Staff / Karyawan
- Daftar akun (memilih peran: Mahasiswa, Staff, atau Karyawan).
- Login dan logout.
- Melihat ringkasan jumlah laporan (total, menunggu, diproses, selesai) di halaman **Laporan Saya**.
- Membuat laporan kerusakan: judul, kategori, lokasi, deskripsi, dan foto (opsional, maks. 2 MB).
- Melihat daftar dan detail laporan sendiri.
- Mengecek status laporan: **Menunggu**, **Diproses**, **Selesai**, atau **Ditolak**.
- Membaca tanggapan dari Admin Kampus.
- Mengedit atau menghapus laporan sendiri **selama statusnya masih Menunggu**.

### Admin Kampus (pihak kampus)
- Halaman **Semua Laporan** berisi ringkasan seluruh laporan kampus sekaligus daftar laporannya.
- Melihat semua laporan, mencari (judul/lokasi/nama pelapor), dan memfilter berdasarkan status.
- Melihat detail laporan beserta data pelapor dan foto.
- Mengubah status laporan dan menulis tanggapan untuk pelapor.
- Melihat daftar pengguna kampus beserta jumlah laporannya.

---

## Teknologi

- **Laravel 13** (PHP 8.3+)
- **SQLite** (database bawaan, tidak perlu instalasi MySQL)
- **Blade** (template HTML)
- **Bootstrap 5** (file CSS & JS sudah disimpan di `public/assets/bootstrap`, jadi tidak butuh internet saat dijalankan)
- Tanpa build tool (tidak perlu `npm run build`)

---

## Cara Menjalankan

Buka terminal di folder project (`E:\FINAL PBO\backup-laravel`), lalu jalankan:

```bash
composer install
```

Jika file `.env` belum ada:

```bash
copy .env.example .env
php artisan key:generate
```

Pastikan file `database/database.sqlite` ada. Jika belum ada, buat file kosong dengan nama itu di folder `database/`.

Siapkan database dan data demo:

```bash
php artisan migrate:fresh --seed
```

Buat link penyimpanan foto:

```bash
php artisan storage:link
```

Jalankan aplikasi:

```bash
php artisan serve
```

Lalu buka **http://localhost:8000** di browser.

> Catatan: `migrate:fresh --seed` akan mengosongkan database lalu mengisi ulang data demo. Aman dijalankan kapan saja saat belajar.

---

## Akun Demo

Semua akun demo memakai password: **`password`**

| Peran | Email | Keterangan |
|---|---|---|
| Admin Kampus | `admin@kampus.test` | Mengelola semua laporan |
| Mahasiswa | `mahasiswa@kampus.test` | Pelapor (Budi Santoso) |
| Staff | `staff@kampus.test` | Pelapor (Siti Aminah) |
| Karyawan | `karyawan@kampus.test` | Pelapor (Andi Pratama) |

Database juga sudah berisi 5 contoh laporan dengan berbagai status.

---

## Alur Pemakaian

1. **Pelapor** mendaftar atau login, lalu membuat laporan kerusakan.
2. Laporan baru otomatis berstatus **Menunggu**.
3. **Admin Kampus** membuka menu *Semua Laporan*, memilih laporan, lalu mengubah status (misalnya menjadi **Diproses**) dan menulis tanggapan.
4. **Pelapor** membuka *Laporan Saya* untuk melihat status terbaru dan tanggapan dari admin.
5. Jika perbaikan selesai, admin mengubah status menjadi **Selesai**. Jika tidak dapat ditindaklanjuti, admin mengubahnya menjadi **Ditolak** dan menjelaskan alasannya di tanggapan.

---

## Halaman Penting

| Alamat | Halaman | Bisa dibuka oleh |
|---|---|---|
| `/` | Beranda | Semua orang |
| `/register`, `/login` | Daftar dan masuk | Belum login |
| `/laporan` | Laporan Saya (halaman utama pelapor) | Mahasiswa, staff, karyawan |
| `/laporan/create` | Form buat laporan | Mahasiswa, staff, karyawan |
| `/admin/laporan` | Semua Laporan (halaman utama admin) | Admin kampus |
| `/admin/pengguna` | Daftar pengguna kampus | Admin kampus |

Alamat `/dashboard` tetap ada, tetapi hanya bertugas mengarahkan pengguna ke halaman utama sesuai perannya (admin ke *Semua Laporan*, pelapor ke *Laporan Saya*).

---

## Struktur Folder Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php          # login, daftar, logout
│   │   ├── LaporanController.php       # halaman & CRUD laporan pelapor
│   │   └── AdminController.php         # kelola semua laporan & pengguna
│   └── Middleware/
│       └── EnsureUserIsAdmin.php       # membatasi halaman admin
└── Models/
    ├── User.php                        # model pengguna
    └── Laporan.php                     # model laporan

config/
└── laporan.php                         # daftar peran, kategori, status, warna badge

database/
├── migrations/                         # struktur tabel database
└── seeders/DatabaseSeeder.php          # akun demo & contoh laporan

resources/views/
├── layouts/app.blade.php               # navbar, pesan, footer (kerangka utama)
├── home.blade.php                      # halaman beranda
├── auth/                               # login & register
├── laporan/                            # halaman pelapor
├── admin/                              # halaman admin
└── errors/                             # halaman 403 & 404

public/assets/
├── app.css                             # gaya tampilan (warna, kartu, dll)
└── bootstrap/                          # Bootstrap 5 lokal

routes/
└── web.php                             # daftar alamat halaman (URL)
```

---

## Cara Memodifikasi dengan Mudah

### Menambah / mengubah kategori kerusakan
Buka `config/laporan.php`, lalu ubah daftar `kategori`:

```php
'kategori' => [
    'Fasilitas Gedung',
    'Listrik',
    'Air & Sanitasi',
    'Jaringan & Internet',
    'Perabot Ruangan',
    'Lainnya',
    'Taman & Parkir', // contoh menambah kategori baru
],
```

### Mengubah nama status atau warna badge
Masih di `config/laporan.php`, ubah bagian `status` dan `warna_status`.
Warna mengikuti nama warna Bootstrap, misalnya `warning`, `info`, `success`, `danger`, `primary`, `secondary`.

### Mengubah nama aplikasi
Ubah `APP_NAME` di file `.env` (dan `.env.example`), misalnya:

```env
APP_NAME="SILAPOR Kampus"
```

### Mengubah tampilan
- Kerangka halaman (navbar & footer): `resources/views/layouts/app.blade.php`
- Warna dan gaya: `public/assets/app.css`
- Teks halaman beranda: `resources/views/home.blade.php`

### Mengubah alur / aturan
- URL halaman: `routes/web.php`
- Proses simpan/edit/hapus laporan: `app/Http/Controllers/LaporanController.php`
- Proses ubah status & tanggapan admin: `app/Http/Controllers/AdminController.php`
- Aturan wajib isi form: method `validasiLaporan()` di `LaporanController.php`

### Menambah akun admin baru
Daftar akun demo ada di `database/seeders/DatabaseSeeder.php`. Tambahkan `User::updateOrCreate(...)` dengan `'role' => 'admin'`, lalu jalankan:

```bash
php artisan db:seed
```

---

## Testing

Project ini masih menyertakan test contoh bawaan Laravel untuk memastikan halaman beranda bisa dibuka. Jalankan dengan:

```bash
php artisan test
```

---

## Catatan & Troubleshooting

- **Foto tidak muncul?** Jalankan `php artisan storage:link`, lalu pastikan `APP_URL` di `.env` sesuai alamat yang dibuka di browser.
- **Upload foto gagal?** Ukuran maksimal 2 MB. Batas upload PHP (di `php.ini`) juga harus mencukupi (`upload_max_filesize` dan `post_max_size`).
- **Ingin mengulang data dari awal?** Jalankan `php artisan migrate:fresh --seed`.
- **Halaman 403 saat membuka menu admin?** Pastikan login memakai akun dengan role `admin`, misalnya `admin@kampus.test`.
- File `resources/css/app.css`, `resources/js/app.js`, dan konfigurasi Vite/Tailwind bawaan Laravel tidak dipakai; tampilan sepenuhnya memakai Bootstrap lokal di `public/assets`.
