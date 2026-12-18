<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    // Nama tabel di database adalah 'laporan' (bukan 'laporans')
    protected $table = 'laporan';

    // Kolom yang boleh diisi lewat Laporan::create([...]) / $laporan->update([...])
    protected $fillable = ['user_id', 'judul', 'kategori', 'lokasi', 'deskripsi', 'foto', 'status', 'tanggapan'];

    /**
     * Pengguna yang membuat laporan ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Label status untuk ditampilkan, contoh: "Menunggu".
     */
    public function statusLabel(): string
    {
        return config('laporan.status.'.$this->status, ucfirst((string) $this->status));
    }

    /**
     * Warna badge Bootstrap untuk status, contoh: "warning".
     */
    public function statusWarna(): string
    {
        return config('laporan.warna_status.'.$this->status, 'secondary');
    }

    /**
     * Laporan hanya boleh diubah/dihapus pelapor selama statusnya masih menunggu.
     */
    public function bisaDiubahPelapor(): bool
    {
        return $this->status === 'menunggu';
    }

    /**
     * URL foto laporan, atau null jika tidak ada foto.
     */
    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }
}
