<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Semua halaman untuk Admin Kampus ada di controller ini:
 * - daftar semua laporan (sekaligus halaman utama admin)
 * - detail laporan & ubah status/tanggapan
 * - daftar pengguna
 */
class AdminController extends Controller
{
    /**
     * Halaman utama admin: statistik + daftar semua laporan.
     * Bisa difilter berdasarkan status dan dicari.
     */
    public function laporan(Request $request)
    {
        $ringkasan = [
            'total' => Laporan::count(),
            'menunggu' => Laporan::where('status', 'menunggu')->count(),
            'diproses' => Laporan::where('status', 'diproses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'ditolak' => Laporan::where('status', 'ditolak')->count(),
            'pengguna' => User::where('role', '!=', 'admin')->count(),
        ];

        $query = Laporan::with('user')->latest();

        // Filter berdasarkan status (kalau dipilih)
        $status = $request->input('status');
        if ($status && array_key_exists($status, config('laporan.status'))) {
            $query->where('status', $status);
        }

        // Pencarian berdasarkan judul, lokasi, atau nama pelapor
        if ($request->filled('cari')) {
            $kataKunci = $request->input('cari');

            $query->where(function ($subQuery) use ($kataKunci) {
                $subQuery->where('judul', 'like', '%'.$kataKunci.'%')
                    ->orWhere('lokasi', 'like', '%'.$kataKunci.'%')
                    ->orWhereHas('user', function ($userQuery) use ($kataKunci) {
                        $userQuery->where('name', 'like', '%'.$kataKunci.'%');
                    });
            });
        }

        $laporan = $query->paginate(10)->withQueryString();

        return view('admin.laporan.index', compact('laporan', 'ringkasan'));
    }

    /**
     * Detail laporan + form ubah status & tanggapan.
     */
    public function detailLaporan(Laporan $laporan)
    {
        $laporan->load('user');

        return view('admin.laporan.show', compact('laporan'));
    }

    /**
     * Simpan status dan tanggapan dari admin.
     */
    public function updateStatus(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('laporan.status')))],
            'tanggapan' => ['nullable', 'string', 'max:1000'],
        ]);

        $laporan->update($data);

        return redirect()
            ->route('admin.laporan.show', $laporan)
            ->with('sukses', 'Status dan tanggapan laporan berhasil disimpan.');
    }

    /**
     * Daftar semua pengguna kampus beserta jumlah laporannya.
     */
    public function pengguna()
    {
        $pengguna = User::withCount('laporan')->latest()->paginate(10);

        return view('admin.pengguna.index', compact('pengguna'));
    }
}
