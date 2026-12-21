<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Fungsi untuk membuka notifikasi
    public function buka(Request $request, Notifikasi $notifikasi)
    {
        // Cek apakah notifikasi ini punya pengguna yang sedang login
        abort_if(! $notifikasi->milik($request->user()), 403, 'Kamu tidak boleh membuka notifikasi milik pengguna lain.');

        // Tandai notifikasi sebagai sudah dibaca
        $notifikasi->update(['dibaca' => true]);

        // Ambil laporan yang berhubungan dengan notifikasi
        $laporan = $notifikasi->laporan;

        // Kalau laporan tidak ditemukan, kembali ke halaman utama
        if (! $laporan) {
            return redirect()->route('home');
        }

        // Kalau admin, buka halaman laporan admin
        // Kalau pengguna biasa, buka halaman laporan sendiri
        $tujuan = $request->user()->isAdmin() ? 'admin.laporan.show' : 'laporan.show';

        // Buka halaman laporan sesuai jenis pengguna
        return redirect()->route($tujuan, $laporan);
    }

    // Fungsi untuk membaca semua notifikasi sekaligus
    public function bacaSemua(Request $request)
    {
        // Cari notifikasi yang belum dibaca, lalu tandai semuanya sudah dibaca
        $request->user()->notifikasi()->where('dibaca', false)->update(['dibaca' => true]);

        // Kembali ke halaman sebelumnya sambil membawa pesan berhasil
        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}