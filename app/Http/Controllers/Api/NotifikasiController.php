<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Daftar 20 notifikasi terbaru + jumlah yang belum dibaca
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'jumlah_belum_dibaca' => $user->notifikasi()->where('dibaca', false)->count(),
            'data' => $user->notifikasi()->with('laporan')->latest()->take(20)->get()
                ->map(fn (Notifikasi $item) => $item->dataApi()),
        ]);
    }

    // Tandai satu notifikasi sudah dibaca (hanya milik sendiri)
    public function baca(Request $request, Notifikasi $notifikasi)
    {
        abort_if(! $notifikasi->milik($request->user()), 403, 'Kamu tidak boleh membuka notifikasi milik pengguna lain.');

        $notifikasi->update(['dibaca' => true]);
        $notifikasi->load('laporan');

        return response()->json([
            'message' => 'Notifikasi ditandai sudah dibaca.',
            'data' => $notifikasi->dataApi(),
        ]);
    }

    // Tandai semua notifikasi milik pengguna sebagai sudah dibaca
    public function bacaSemua(Request $request)
    {
        $request->user()->notifikasi()->where('dibaca', false)->update(['dibaca' => true]);

        return response()->json([
            'message' => 'Semua notifikasi ditandai sudah dibaca.',
            'jumlah_belum_dibaca' => 0,
        ]);
    }
}
