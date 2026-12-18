<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    /**
     * Halaman /dashboard mengarahkan pengguna sesuai perannya:
     * admin ke daftar semua laporan, pelapor ke laporan miliknya.
     */
    public function dashboard()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.laporan.index');
        }

        return redirect()->route('laporan.index');
    }

    /**
     * Halaman utama pelapor: ringkasan + daftar laporan milik sendiri.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Jumlah laporan milik user berdasarkan status (untuk kartu ringkasan)
        $ringkasan = [
            'total' => $user->laporan()->count(),
            'menunggu' => $user->laporan()->where('status', 'menunggu')->count(),
            'diproses' => $user->laporan()->where('status', 'diproses')->count(),
            'selesai' => $user->laporan()->where('status', 'selesai')->count(),
        ];

        $laporan = $user->laporan()->latest()->paginate(8);

        return view('laporan.index', compact('laporan', 'ringkasan'));
    }

    /**
     * Tampilkan form "Buat Laporan".
     */
    public function create()
    {
        // Model kosong supaya form yang sama bisa dipakai untuk create & edit
        $laporan = new Laporan;

        return view('laporan.create', compact('laporan'));
    }

    /**
     * Simpan laporan baru.
     */
    public function store(Request $request)
    {
        $data = $this->validasiLaporan($request);

        // Data yang diisi otomatis oleh sistem
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'menunggu';

        // Simpan foto (opsional) ke storage/app/public/laporan
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        Laporan::create($data);

        return redirect()
            ->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dikirim. Kamu bisa memantau statusnya di halaman ini.');
    }

    /**
     * Detail satu laporan (hanya milik sendiri).
     */
    public function show(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikSendiri($request, $laporan);

        $laporan->load('user');

        return view('laporan.show', compact('laporan'));
    }

    /**
     * Tampilkan form edit laporan.
     */
    public function edit(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikSendiri($request, $laporan);

        // Laporan yang sudah ditangani admin tidak boleh diubah lagi
        if (! $laporan->bisaDiubahPelapor()) {
            return redirect()
                ->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        return view('laporan.edit', compact('laporan'));
    }

    /**
     * Simpan perubahan laporan.
     */
    public function update(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikSendiri($request, $laporan);

        if (! $laporan->bisaDiubahPelapor()) {
            return redirect()
                ->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');
        }

        $data = $this->validasiLaporan($request);

        // Kalau ada foto baru, hapus foto lama lalu simpan foto baru
        if ($request->hasFile('foto')) {
            $this->hapusFoto($laporan);
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->update($data);

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('sukses', 'Laporan berhasil diperbarui.');
    }

    /**
     * Hapus laporan (hanya saat statusnya masih menunggu).
     */
    public function destroy(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikSendiri($request, $laporan);

        if (! $laporan->bisaDiubahPelapor()) {
            return redirect()
                ->route('laporan.show', $laporan)
                ->with('error', 'Laporan yang sudah ditangani tidak dapat dihapus.');
        }

        $this->hapusFoto($laporan);
        $laporan->delete();

        return redirect()
            ->route('laporan.index')
            ->with('sukses', 'Laporan berhasil dihapus.');
    }

    /**
     * Aturan validasi form laporan (dipakai saat tambah dan edit).
     */
    private function validasiLaporan(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'kategori' => ['required', Rule::in(config('laporan.kategori'))],
            'lokasi' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            // Foto opsional, maksimal 2 MB (2048 KB)
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    /**
     * Cegah pengguna membuka/mengubah laporan milik orang lain.
     */
    private function pastikanMilikSendiri(Request $request, Laporan $laporan): void
    {
        abort_if(
            $laporan->user_id !== $request->user()->id,
            403,
            'Kamu tidak boleh mengakses laporan milik orang lain.'
        );
    }

    /**
     * Hapus file foto dari storage (kalau ada).
     */
    private function hapusFoto(Laporan $laporan): void
    {
        if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
            Storage::disk('public')->delete($laporan->foto);
        }
    }
}
