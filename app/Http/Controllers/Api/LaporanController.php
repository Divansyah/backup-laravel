<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Daftar laporan milik pengguna yang login (10 per halaman)
    public function index(Request $request)
    {
        $laporan = $request->user()->laporan()->latest()->paginate(10)
            ->through(fn (Laporan $item) => $item->dataApi());

        return response()->json($laporan);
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

        return response()->json([
            'message' => 'Laporan berhasil dikirim.',
            'data' => $laporan->dataApi(),
        ], 201);
    }

    // Detail satu laporan (hanya milik sendiri)
    public function show(Request $request, Laporan $laporan)
    {
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        return response()->json(['data' => $laporan->dataApi()]);
    }

    // Perbarui laporan (hanya milik sendiri & status masih menunggu)
    public function update(LaporanRequest $request, Laporan $laporan)
    {
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        if (! $laporan->bisaDiubahPelapor()) {
            return response()->json([
                'message' => 'Laporan yang sudah ditangani tidak dapat diubah lagi.',
            ], 403);
        }

        $data = $request->validated();

        // Kalau ada foto baru, hapus foto lama lalu simpan foto baru
        if ($request->hasFile('foto')) {
            $laporan->hapusFoto();
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->update($data);

        return response()->json([
            'message' => 'Laporan berhasil diperbarui.',
            'data' => $laporan->dataApi(),
        ]);
    }

    // Hapus laporan (hanya milik sendiri & status masih menunggu)
    public function destroy(Request $request, Laporan $laporan)
    {
        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');

        if (! $laporan->bisaDiubahPelapor()) {
            return response()->json([
                'message' => 'Laporan yang sudah ditangani tidak dapat dihapus.',
            ], 403);
        }

        $laporan->hapusFoto();
        $laporan->delete();

        return response()->json(['message' => 'Laporan berhasil dihapus.']);
    }
}
