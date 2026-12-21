<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStatusRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Fungsi untuk menampilkan halaman utama admin
    public function laporan(Request $request)
    {
        // Menghitung jumlah semua laporan berdasarkan statusnya
        // Sekalian menghitung jumlah pengguna yang bukan admin
        $ringkasan = [
            'total' => Laporan::count(),
            'menunggu' => Laporan::where('status', 'menunggu')->count(),
            'diproses' => Laporan::where('status', 'diproses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'ditolak' => Laporan::where('status', 'ditolak')->count(),
            'pengguna' => User::where('role', '!=', 'admin')->count(),
        ];

        // Mengambil semua laporan beserta data orang yang membuat laporan
        // Mengurutkan laporan dari yang paling baru
        // Menyaring laporan sesuai pencarian dan filter
        // Menampilkan 10 laporan dalam satu halaman
        $laporan = Laporan::with('user')->latest()
            ->saring($request)
            ->paginate(10)
            ->withQueryString();

        // Mengirim data laporan dan ringkasan ke halaman admin
        return view('admin.laporan.index', compact('laporan', 'ringkasan'));
    }

    // Fungsi untuk melihat isi lengkap sebuah laporan
    public function detailLaporan(Laporan $laporan)
    {
        // Mengambil data pengguna yang membuat laporan
        $laporan->load('user');

        // Menampilkan halaman detail laporan
        return view('admin.laporan.show', compact('laporan'));
    }

    // Fungsi untuk mengubah status laporan dan memberikan tanggapan
    public function updateStatus(UpdateStatusRequest $request, Laporan $laporan)
    {
        // Menyimpan status dan tanggapan yang sudah lolos pemeriksaan
        $laporan->update($request->validated());

        // Mengirim kabar kepada pelapor bahwa status laporannya berubah
        Notifikasi::statusDiubah($laporan, $request->user());

        // Kembali ke halaman detail laporan sambil menampilkan pesan berhasil
        return redirect()->route('admin.laporan.show', $laporan)
            ->with('sukses', 'Status dan tanggapan laporan berhasil disimpan.');
    }

    // Fungsi untuk menampilkan daftar semua pengguna kampus
    public function pengguna()
    {
        // Mengambil data pengguna sekaligus menghitung jumlah laporan mereka
        // Menampilkan 10 pengguna dalam satu halaman
        $pengguna = User::withCount('laporan')->latest()->paginate(10);

        // Mengirim data pengguna ke halaman daftar pengguna
        return view('admin.pengguna.index', compact('pengguna'));
    }
}