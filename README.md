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

