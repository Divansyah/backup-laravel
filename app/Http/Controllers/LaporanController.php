<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Menampilkan semua laporan punya pengguna
    public function index(Request $request)
    {
        // Mengambil data pengguna yang sedang login
        $user = $request->user();

        // Menghitung jumlah laporan sesuai statusnya
        $ringkasan = [
            'total' => $user->laporan()->count(),
            'menunggu' => $user->laporan()->where('status', 'menunggu')->count(),
            'diproses' => $user->laporan()->where('status', 'diproses')->count(),
            'selesai' => $user->laporan()->where('status', 'selesai')->count(),
        ];

        // Mengambil laporan terbaru, 8 laporan setiap halaman
        $laporan = $user->laporan()->latest()->paginate(8);

        // Mengirim data laporan ke halaman laporan
        return view('laporan.index', compact('laporan', 'ringkasan'));
    }

    // Menampilkan formulir untuk membuat laporan baru
    public function create()
    {
        return view('laporan.form', ['laporan' => new Laporan]);
    }

    // Menyimpan laporan baru dari pengguna
    public function store(LaporanRequest $request)
    {
        // Mengambil data yang sudah diperiksa
        $data = $request->validated();

        // Mencatat siapa yang membuat laporan
        $data['user_id'] = $request->user()->id;

        // Memberi status awal menunggu
        $data['status'] = 'menunggu';

        // Mengecek apakah ada foto yang ikut dikirim
        if ($request->hasFile('foto')) {
            // Menyimpan foto laporan
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        // Memasukkan laporan baru ke database
        $laporan = Laporan::create($data);

        // Mengirim notifikasi bahwa ada laporan baru
        Notifikasi::laporanBaru($laporan, $request->user());

        // Kembali ke daftar laporan sambil membawa pesan berhasil
        return redirect()->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dikirim. Kamu bisa memantau statusnya di halaman ini.');
    }

    // Menampilkan isi laporan
    public function show(Request $request, Laporan $laporan)
    {
        // Mengecek apakah laporan ini benar punya pengguna yang login
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Mengambil data orang yang membuat laporan
        $laporan->load('user');

        // Menampilkan halaman detail laporan
        return view('laporan.show', compact('laporan'));
    }

    // Menampilkan formulir untuk mengedit laporan
    public function edit(Request $request, Laporan $laporan)
    {
        // Mengecek apakah laporan ini milik pengguna yang login
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Mengecek apakah laporan masih boleh diedit
        if (! $laporan->bisaDiubahPelapor()) {
            // Kalau sudah tidak boleh diedit, kembali ke halaman detail
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        // Membuka formulir berisi data laporan yang mau diedit
        return view('laporan.form', compact('laporan'));
    }

    // Menyimpan perubahan pada laporan
    public function update(LaporanRequest $request, Laporan $laporan)
    {
        // Mengecek apakah laporan ini milik pengguna yang login
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Mengecek apakah laporan masih boleh diubah
        if (! $laporan->bisaDiubahPelapor()) {
            // Kalau sudah tidak boleh diubah, kembali ke halaman detail
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        // Mengambil data baru yang sudah diperiksa
        $data = $request->validated();

        // Mengecek apakah ada foto baru yang diunggah
        if ($request->hasFile('foto')) {
            // Menghapus foto yang lama
            $laporan->hapusFoto();

            // Menyimpan foto yang baru
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        // Menyimpan perubahan laporan ke database
        $laporan->update($data);

        // Kembali ke halaman detail sambil membawa pesan berhasil
        return redirect()->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil diperbarui.');
    }

    // Menghapus laporan milik pengguna
    public function destroy(Request $request, Laporan $laporan)
    {
        // Mengecek apakah laporan ini milik pengguna yang login
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Mengecek apakah laporan masih boleh dihapus
        if (! $laporan->bisaDiubahPelapor()) {
            // Kalau sudah tidak boleh dihapus, kembali ke halaman detail
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat dihapus.');
        }

        // Menghapus foto laporan terlebih dahulu
        $laporan->hapusFoto();

        // Menghapus data laporan dari database
        $laporan->delete();

        // Kembali ke daftar laporan sambil membawa pesan berhasil
        return redirect()->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dihapus.');
    }
}
