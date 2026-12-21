<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{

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


    public function create()
    {
        return view('laporan.form', ['laporan' => new Laporan]);
    }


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


    public function show(Request $request, Laporan $laporan)
    {

        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');


        $laporan->load('user');


        return view('laporan.show', compact('laporan'));
    }


    public function edit(Request $request, Laporan $laporan)
    {

        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');


        if (! $laporan->bisaDiubahPelapor()) {

            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }


        return view('laporan.form', compact('laporan'));
    }


    public function update(LaporanRequest $request, Laporan $laporan)
    {

        abort_if(! $laporan->milik($request->user()), 403, 'Kamu tidak boleh mengakses laporan milik orang lain.');


        if (! $laporan->bisaDiubahPelapor()) {

            return redirect()->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }


        $data = $request->validated();


        if ($request->hasFile('foto')) {

            $laporan->hapusFoto();


            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }


        $laporan->update($data);


        return redirect()->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil diperbarui.');
    }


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
