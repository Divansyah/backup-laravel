<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Tandai satu notifikasi sudah dibaca, lalu buka laporan terkait
    public function buka(Request $request, Notifikasi $notifikasi)
    {
        abort_if(! $notifikasi->milik($request->user()), 403, 'Kamu tidak boleh membuka notifikasi milik pengguna lain.');

        $notifikasi->update(['dibaca' => true]);
        $laporan = $notifikasi->laporan;

        if (! $laporan) {
            return redirect()->route('home');
        }

        // Admin diarahkan ke detail laporan admin, pelapor ke detail laporannya
        $tujuan = $request->user()->isAdmin() ? 'admin.laporan.show' : 'laporan.show';

        return redirect()->route($tujuan, $laporan);
    }

    // Tandai semua notifikasi milik pengguna sebagai sudah dibaca
    public function bacaSemua(Request $request)
    {
        $request->user()->notifikasi()->where('dibaca', false)->update(['dibaca' => true]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
