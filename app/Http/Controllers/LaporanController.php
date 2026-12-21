<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Menampilkan daftar laporan milik pengguna beserta ringkasan jumlah laporan
    public function index(Request $request)
    {
        // Mengambil data pengguna yang sedang login
        $user = $request->user();

        // Menghitung jumlah laporan berdasarkan masing-masing status
        $ringkasan = [
            'total' => $user->laporan()->count(),
            'menunggu' => $user->laporan()->where('status', 'menunggu')->count(),
            'diproses' => $user->laporan()->where('status', 'diproses')->count(),
            'selesai' => $user->laporan()->where('status', 'selesai')->count(),
        ];

        // Mengambil laporan terbaru milik pengguna dengan maksimal 8 data per halaman
        $laporan = $user->laporan()->latest()->paginate(8);

        // Mengirim data laporan dan ringkasan ke halaman laporan
        return view('laporan.index', compact('laporan', 'ringkasan'));
    }

    // Menampilkan formulir untuk membuat laporan baru
    public function create()
    {
        return view('laporan.form', ['laporan' => new Laporan]);
    }

    // Menyimpan laporan baru yang dikirim oleh pengguna
    public function store(LaporanRequest $request)
    {
        // Mengambil data yang sudah lolos validasi
        $data = $request->validated();

        // Menambahkan ID pengguna yang sedang login
        $data['user_id'] = $request->user()->id;

        // Menetapkan status awal laporan menjadi menunggu
        $data['status'] = 'menunggu';

        // Memeriksa apakah pengguna mengunggah foto laporan
        if ($request->hasFile('foto')) {
            // Menyimpan foto ke penyimpanan publik
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        // Membuat data laporan baru di database
        $laporan = Laporan::create($data);

        // Membuat notifikasi untuk laporan yang baru dikirim
        Notifikasi::laporanBaru($laporan, $request->user());

        // Mengarahkan pengguna kembali ke halaman laporan dengan pesan berhasil
        return redirect()->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dikirim. Kamu bisa memantau statusnya di halaman ini.');
    }

    // Menampilkan detail laporan milik pengguna
    public function show(Request $request, Laporan $laporan)
    {
        // Memastikan pengguna hanya dapat mengakses laporan miliknya sendiri
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Memuat data pengguna yang membuat laporan
        $laporan->load('user');

        // Mengirim data laporan ke halaman detail
        return view('laporan.show', compact('laporan'));
    }

    // Menampilkan formulir untuk mengubah laporan
    public function edit(Request $request, Laporan $laporan)
    {
        // Memastikan laporan merupakan milik pengguna yang sedang login
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Memeriksa apakah laporan masih boleh diubah oleh pelapor
        if (! $laporan->bisaDiubahPelapor()) {
            // Mengarahkan kembali ke halaman detail jika laporan tidak dapat diubah
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        // Menampilkan formulir dengan data laporan yang akan diedit
        return view('laporan.form', compact('laporan'));
    }

    // Memperbarui data laporan yang sudah ada
    public function update(LaporanRequest $request, Laporan $laporan)
    {
        // Memastikan laporan merupakan milik pengguna yang sedang login
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Memeriksa apakah laporan masih dapat diperbarui
        if (! $laporan->bisaDiubahPelapor()) {
            // Mengarahkan kembali jika laporan sudah tidak dapat diubah
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        // Mengambil data terbaru yang sudah lolos validasi
        $data = $request->validated();

        // Memeriksa apakah pengguna mengunggah foto pengganti
        if ($request->hasFile('foto')) {
            // Menghapus foto lama dari penyimpanan
            $laporan->hapusFoto();

            // Menyimpan foto baru ke penyimpanan publik
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        // Memperbarui data laporan di database
        $laporan->update($data);

        // Mengarahkan pengguna ke halaman detail dengan pesan berhasil
        return redirect()->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil diperbarui.');
    }

    // Menghapus laporan yang masih dapat diubah oleh pelapor
    public function destroy(Request $request, Laporan $laporan)
    {
        // Memastikan laporan merupakan milik pengguna yang sedang login
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        // Memeriksa apakah laporan masih boleh dihapus
        if (! $laporan->bisaDiubahPelapor()) {
            // Mengarahkan kembali jika laporan sudah tidak dapat dihapus
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat dihapus.');
        }

        // Menghapus foto laporan dari penyimpanan
        $laporan->hapusFoto();

        // Menghapus data laporan dari database
        $laporan->delete();

        // Mengarahkan pengguna kembali ke daftar laporan dengan pesan berhasil
        return redirect()->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dihapus.');
    }
}
