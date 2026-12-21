<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStatusRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{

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





        $laporan = Laporan::with('user')->latest()
            ->saring($request)
            ->paginate(10)
            ->withQueryString();


        return view('admin.laporan.index', compact('laporan', 'ringkasan'));
    }


    public function detailLaporan(Laporan $laporan)
    {

        $laporan->load('user');


        return view('admin.laporan.show', compact('laporan'));
    }


    public function updateStatus(UpdateStatusRequest $request, Laporan $laporan)
    {

        $laporan->update($request->validated());


        Notifikasi::statusDiubah($laporan, $request->user());


        return redirect()->route('admin.laporan.show', $laporan)
            ->with('sukses', 'Status dan tanggapan laporan berhasil disimpan.');
    }


    public function pengguna()
    {


        $pengguna = User::withCount('laporan')->latest()->paginate(10);


        return view('admin.pengguna.index', compact('pengguna'));
    }
}