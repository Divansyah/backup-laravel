<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Halaman "Laporan Saya": ringkasan + daftar laporan milik sendiri
    public function index(Request $request)
    {
        $user = $request->user();

        $ringkasan = [
            'total' => $user->laporan()->count(),
            'menunggu' => $user->laporan()->where('status', 'menunggu')->count(),
            'diproses' => $user->laporan()->where('status', 'diproses')->count(),
            'selesai' => $user->laporan()->where('status', 'selesai')->count(),
        ];

        $laporan = $user->laporan()->latest()->paginate(8);

        return view('laporan.index', compact('laporan', 'ringkasan'));
    }

    // Tampilkan form buat laporan
    public function create()
    {
        return view('laporan.form', ['laporan' => new Laporan]);
    }

    // Simpan laporan baru (status awal: menunggu)
    public function store(LaporanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'menunggu';

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $laporan = Laporan::create($data);
        Notifikasi::laporanBaru($laporan, $request->user());

        return redirect()->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dikirim. Kamu bisa memantau statusnya di halaman ini.');
    }

    // Detail laporan (hanya milik sendiri)
    public function show(Request $request, Laporan $laporan)
    {
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        $laporan->load('user');

        return view('laporan.show', compact('laporan'));
    }

    // Tampilkan form edit laporan
    public function edit(Request $request, Laporan $laporan)
    {
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        if (! $laporan->bisaDiubahPelapor()) {
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        return view('laporan.form', compact('laporan'));
    }

    // Simpan perubahan laporan
    public function update(LaporanRequest $request, Laporan $laporan)
    {
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        if (! $laporan->bisaDiubahPelapor()) {
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        $data = $request->validated();

        // Kalau ada foto baru, hapus foto lama lalu simpan foto baru
        if ($request->hasFile('foto')) {
            $laporan->hapusFoto();
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->update($data);

        return redirect()->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil diperbarui.');
    }

    // Hapus laporan (hanya saat status masih menunggu)
    public function destroy(Request $request, Laporan $laporan)
    {
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        if (! $laporan->bisaDiubahPelapor()) {
            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat dihapus.');
        }

        $laporan->hapusFoto();
        $laporan->delete();

        return redirect()->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dihapus.');
    }
}
