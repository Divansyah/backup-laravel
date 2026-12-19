<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStatusRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Semua laporan kampus + filter status & pencarian
    public function laporan(Request $request)
    {
        $laporan = Laporan::with('user')->latest()
            ->saring($request)
            ->paginate(10)
            ->through(fn (Laporan $item) => $item->dataApi(true));

        return response()->json($laporan);
    }

    // Detail satu laporan beserta data pelapornya
    public function detailLaporan(Laporan $laporan)
    {
        $laporan->load('user');

        return response()->json(['data' => $laporan->dataApi(true)]);
    }

    // Simpan status & tanggapan, lalu kabari pelapor lewat notifikasi
    public function updateStatus(UpdateStatusRequest $request, Laporan $laporan)
    {
        $laporan->update($request->validated());
        Notifikasi::statusDiubah($laporan, $request->user());
        $laporan->load('user');

        return response()->json([
            'message' => 'Status dan tanggapan laporan berhasil disimpan.',
            'data' => $laporan->dataApi(true),
        ]);
    }

    // Daftar pengguna kampus beserta jumlah laporannya
    public function pengguna()
    {
        $pengguna = User::withCount('laporan')->latest()->paginate(10)
            ->through(fn (User $user) => $user->dataApi() + ['jumlah_laporan' => $user->laporan_count]);

        return response()->json($pengguna);
    }
}
