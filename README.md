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
- Mendapat **notifikasi** (ikon lonceng di navbar) saat status atau tanggapan laporannya diperbarui oleh Admin Kampus.
- Mengedit atau menghapus laporan sendiri **selama statusnya masih Menunggu**.

### Admin Kampus (pihak kampus)
- Halaman **Semua Laporan** berisi ringkasan seluruh laporan kampus sekaligus daftar laporannya.
- Melihat semua laporan, mencari (judul/lokasi/nama pelapor), dan memfilter berdasarkan status.
- Melihat detail laporan beserta data pelapor dan foto.
- Mengubah status laporan dan menulis tanggapan untuk pelapor.
- Mendapat **notifikasi** (ikon lonceng di navbar) setiap ada laporan baru dari pelapor.
- Melihat daftar pengguna kampus beserta jumlah laporannya.

### Notifikasi
- Notifikasi muncul di dalam aplikasi saja (tanpa email, WhatsApp, atau notifikasi browser).
- Ikon lonceng di navbar menampilkan jumlah notifikasi yang belum dibaca.
- Klik notifikasi untuk membuka laporan terkait dan menandainya sudah dibaca.
- Tombol **Tandai semua dibaca** menandai seluruh notifikasi sebagai sudah dibaca.
- Notifikasi lama (sebelum fitur ini ada) tidak dibuat otomatis; notifikasi muncul saat ada aksi baru.

---

## Teknologi

- **Laravel 13** (PHP 8.3+)
- **SQLite** (database bawaan, tidak perlu instalasi MySQL)
- **Laravel Sanctum** (autentikasi API dengan token)
- **Blade** (template HTML)
- **Bootstrap 5** (file CSS & JS sudah disimpan di `public/assets/bootstrap`, jadi tidak butuh internet saat dijalankan)
- Tanpa build tool: tidak perlu Node.js, npm, Vite, atau Tailwind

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
2. Laporan baru otomatis berstatus **Menunggu**, dan **Admin Kampus** langsung mendapat notifikasi lonceng di navbar.
3. **Admin Kampus** membuka menu *Semua Laporan* (atau klik notifikasinya), memilih laporan, lalu mengubah status (misalnya menjadi **Diproses**) dan menulis tanggapan.
4. **Pelapor** mendapat notifikasi lonceng bahwa status/tanggapan laporannya diperbarui, lalu bisa membuka *Laporan Saya* untuk melihat status terbaru dan tanggapan dari admin.
5. Jika perbaikan selesai, admin mengubah status menjadi **Selesai**. Jika tidak dapat ditindaklanjuti, admin mengubahnya menjadi **Ditolak** dan menjelaskan alasannya di tanggapan.

Setelah login, admin langsung diarahkan ke *Semua Laporan* dan pelapor langsung diarahkan ke *Laporan Saya*.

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

---

## API (Laravel Sanctum)

Selain tampilan web, SILAPOR menyediakan API JSON di bawah alamat `/api`. Autentikasi memakai **token** (Bearer Token), bukan session/CSRF, sehingga cocok untuk aplikasi mobile, Postman, atau integrasi lain.

### Daftar Endpoint

| Method | Alamat | Fungsi | Perlu token? |
|---|---|---|---|
| POST | `/api/register` | Daftar akun baru (mahasiswa/staff/karyawan) → dapat token | Tidak |
| POST | `/api/login` | Login → dapat token | Tidak |
| GET | `/api/user` | Data pengguna yang sedang login | Ya |
| POST | `/api/logout` | Hapus token yang sedang dipakai | Ya |
| GET | `/api/laporan` | Daftar laporan milik sendiri (10 per halaman) | Ya |
| POST | `/api/laporan` | Buat laporan baru (bisa `multipart/form-data` untuk foto) | Ya |
| GET | `/api/laporan/{id}` | Detail laporan sendiri | Ya |
| PUT/PATCH | `/api/laporan/{id}` | Ubah laporan (hanya jika status masih `menunggu`) | Ya |
| DELETE | `/api/laporan/{id}` | Hapus laporan (hanya jika status masih `menunggu`) | Ya |
| GET | `/api/notifikasi` | Daftar notifikasi + jumlah belum dibaca | Ya |
| POST | `/api/notifikasi/{id}/baca` | Tandai satu notifikasi sudah dibaca | Ya |
| POST | `/api/notifikasi/baca-semua` | Tandai semua notifikasi sudah dibaca | Ya |
| GET | `/api/admin/laporan` | Semua laporan; bisa `?status=menunggu` & `?cari=Budi` | Ya + admin |
| GET | `/api/admin/laporan/{id}` | Detail laporan + data pelapor | Ya + admin |
| PATCH | `/api/admin/laporan/{id}` | Ubah status & tanggapan (sekaligus membuat notifikasi pelapor) | Ya + admin |
| GET | `/api/admin/pengguna` | Daftar pengguna + jumlah laporannya | Ya + admin |

### Cara Memakai API

1. Jalankan aplikasi: `php artisan serve` (alamat dasar `http://localhost:8000`).
2. Login untuk mendapatkan token:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"mahasiswa@kampus.test\",\"password\":\"password\"}"
```

Contoh respons:

```json
{
  "message": "Login berhasil.",
  "token": "1|xxxxxxxxxxxxxxxx",
  "user": { "id": 2, "name": "Budi Santoso", "email": "mahasiswa@kampus.test", "role": "mahasiswa", "role_label": "Mahasiswa", "nomor_induk": "22100123" }
}
```

3. Kirim token di setiap request berikutnya lewat header `Authorization: Bearer <token>`:

```bash
curl http://localhost:8000/api/laporan \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|xxxxxxxxxxxxxxxx"
```

4. Untuk upload foto laporan, pakai `multipart/form-data`:

```bash
curl -X POST http://localhost:8000/api/laporan \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|xxxxxxxxxxxxxxxx" \
  -F "judul=Lampu lorong mati" \
  -F "kategori=Listrik" \
  -F "lokasi=Gedung A, Lantai 1" \
  -F "deskripsi=Lampu tidak menyala sejak kemarin." \
  -F "foto=@C:\foto\lampu.jpg"
```

5. Logout dengan `POST /api/logout` agar token langsung tidak berlaku.

Catatan:
- Di Postman: pilih tab **Authorization → Bearer Token**, lalu tempel token hasil login.
- Semua error di `/api/...` berbentuk JSON: `401` (belum login/token salah), `403` (bukan pemilik/bukan admin), `404` (data tidak ada), `422` (validasi gagal, rinciannya di `errors`).
- Web dan API memakai database yang sama; laporan yang dibuat lewat API langsung muncul di web, begitu juga sebaliknya.
- Daftar alamat API ada di `routes/api.php`; kode controller-nya ada di folder `app/Http/Controllers/Api/`.

---

## Struktur Folder Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php          # login, daftar, logout (web)
│   │   ├── LaporanController.php       # halaman & CRUD laporan pelapor (web)
│   │   ├── AdminController.php         # kelola semua laporan & pengguna (web)
│   │   ├── NotifikasiController.php    # buka & tandai notifikasi (web)
│   │   └── Api/                        # controller API (semua membalas JSON)
│   │       ├── AuthController.php      # register, login, logout, profil
│   │       ├── LaporanController.php   # CRUD laporan pelapor
│   │       ├── NotifikasiController.php# daftar & tandai notifikasi
│   │       └── AdminController.php     # laporan semua, ubah status, pengguna
│   ├── Middleware/
│   │   └── EnsureUserIsAdmin.php       # membatasi halaman admin
│   └── Requests/                       # aturan validasi form (dipakai web & API)
│       ├── LoginRequest.php            # email & password saat login
│       ├── RegisterRequest.php         # pendaftaran akun
│       ├── LaporanRequest.php          # isian laporan kerusakan
│       └── UpdateStatusRequest.php     # status & tanggapan admin
└── Models/
    ├── User.php                        # pengguna + dataApi()
    ├── Laporan.php                     # laporan + filter & dataApi()
    └── Notifikasi.php                  # notifikasi + pembuat pesan otomatis

config/
└── laporan.php                         # daftar peran, kategori, status, warna badge

database/
├── migrations/                         # tabel users, laporan & notifikasi
└── seeders/DatabaseSeeder.php          # akun demo & contoh laporan

resources/views/
├── layouts/app.blade.php               # navbar, pesan, footer (kerangka utama)
├── layouts/notifikasi.blade.php        # lonceng notifikasi di navbar
├── home.blade.php                      # halaman beranda
├── auth/                               # login & register
├── laporan/                            # index, form (buat/edit), show
├── admin/                              # halaman admin
└── errors/                             # halaman 403 & 404

public/assets/
├── app.css                             # gaya tampilan (warna, kartu, dll)
└── bootstrap/                          # Bootstrap 5 lokal

routes/
├── web.php                             # daftar alamat halaman (URL)
└── api.php                             # daftar alamat API (/api/...)
```

Database hanya punya **3 tabel utama**:
- `users` — akun pengguna (nama, email, password, peran, nomor induk).
- `laporan` — laporan kerusakan (pelapor, judul, kategori, lokasi, deskripsi, foto, status, tanggapan).
- `notifikasi` — pemberitahuan untuk pengguna (penerima, laporan terkait, pesan, status sudah/belum dibaca).

Jika laporan dihapus, notifikasi yang terkait ikut terhapus otomatis.

Ada satu tabel pendukung dari Laravel Sanctum:
- `personal_access_tokens` — menyimpan token API yang dibuat saat login/daftar lewat API.

Sesi login web dan cache disimpan sebagai file biasa di `storage/framework`, jadi tidak perlu tabel tambahan.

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

### Mengubah zona waktu
Zona waktu aplikasi diatur di `config/app.php` pada bagian `timezone`. Saat ini memakai `Asia/Makassar` (WITA, Makassar – Sulawesi Selatan).

### Mengubah tampilan
- Kerangka halaman (navbar & footer): `resources/views/layouts/app.blade.php`
- Warna dan gaya: `public/assets/app.css`
- Teks halaman beranda: `resources/views/home.blade.php`
- Isian form laporan (buat & edit): `resources/views/laporan/form.blade.php`

### Mengubah alur / aturan
- URL halaman web: `routes/web.php`; URL API: `routes/api.php`
- Proses simpan/edit/hapus laporan: `LaporanController.php` (web) dan `Api/LaporanController.php` (API)
- Proses ubah status & tanggapan admin: `AdminController.php` (web) dan `Api/AdminController.php` (API)
- Aturan wajib isi form: folder `app/Http/Requests/` — `LaporanRequest.php` (laporan), `RegisterRequest.php` (pendaftaran), `LoginRequest.php` (login), `UpdateStatusRequest.php` (status & tanggapan admin). Karena dipakai web dan API sekaligus, cukup ubah satu file.
- Daftar peran, kategori, status, dan warna badge: `config/laporan.php`.

### Mengubah pesan notifikasi
Semua pembuatan notifikasi ada di `app/Models/Notifikasi.php`:
- `laporanBaru()` — pesan untuk admin saat ada laporan baru.
- `statusDiubah()` — pesan untuk pelapor saat status atau tanggapan diubah admin.
- Tampilan lonceng notifikasi: `resources/views/layouts/notifikasi.blade.php`.

### Menambah akun admin baru
Daftar akun demo ada di `database/seeders/DatabaseSeeder.php` pada array `$akunDemo` dengan format `'kunci' => [nama, email, role, nomor_induk]`. Tambahkan satu baris dengan role `admin`, misalnya:

```php
'admin2' => ['Admin Kedua', 'admin2@kampus.test', 'admin', 'ADM002'],
```

lalu jalankan:

```bash
php artisan db:seed
```

---

## Testing

Ada 29 test: 3 test alur utama (beranda, tamu diarahkan ke login, pengarahan setelah login), 11 test notifikasi (laporan baru, perubahan status/tanggapan, buka notifikasi, tandai semua dibaca, hak akses), dan 15 test API (login token, CRUD laporan, notifikasi, endpoint admin, hak akses). Jalankan dengan:

```bash
php artisan test
```

---

## Catatan & Troubleshooting

- **Foto tidak muncul?** Jalankan `php artisan storage:link`, lalu pastikan `APP_URL` di `.env` sesuai alamat yang dibuka di browser.
- **Upload foto gagal?** Ukuran maksimal 2 MB. Batas upload PHP (di `php.ini`) juga harus mencukupi (`upload_max_filesize` dan `post_max_size`).
- **Ingin mengulang data dari awal?** Jalankan `php artisan migrate:fresh --seed`.
- **Halaman 403 saat membuka menu admin?** Pastikan login memakai akun dengan role `admin`, misalnya `admin@kampus.test`.
- **Notifikasi tidak muncul untuk data lama?** Notifikasi hanya dibuat saat ada aksi baru: pelapor mengirim laporan baru (admin dikabari) atau admin mengubah status/tanggapan (pelapor dikabari). Jika admin menyimpan tanpa mengubah apa pun, notifikasi tidak dibuat.
- **Setelah memperbarui kode, muncul error tabel `notifikasi` tidak ditemukan?** Jalankan `php artisan migrate` (aman, tidak menghapus data yang sudah ada).
- **API membalas `401 Unauthenticated`?** Pastikan sudah login lewat `POST /api/login` dan mengirim header `Authorization: Bearer <token>` di setiap request.
- **Tabel `personal_access_tokens` belum ada setelah memasang API?** Jalankan `php artisan migrate`.
- **Tidak perlu `npm install` atau `npm run build`.** Semua tampilan memakai file Bootstrap lokal di `public/assets`.
