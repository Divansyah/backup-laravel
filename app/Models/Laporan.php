<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Laporan extends Model
{
    // Nama tabel di database adalah 'laporan' (bukan 'laporans')
    protected $table = 'laporan';

    protected $fillable = ['user_id', 'judul', 'kategori', 'lokasi', 'deskripsi', 'foto', 'status', 'tanggapan'];

    // Pengguna yang membuat laporan ini
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Apakah laporan ini milik pengguna tersebut?
    public function milik(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    // Laporan hanya boleh diubah/dihapus pelapor selama statusnya masih menunggu
    public function bisaDiubahPelapor(): bool
    {
        return $this->status === 'menunggu';
    }

    // Label status, contoh: "Menunggu"
    public function statusLabel(): string
    {
        return config('laporan.status.'.$this->status, ucfirst((string) $this->status));
    }

    // Warna badge Bootstrap untuk status, contoh: "warning"
    public function statusWarna(): string
    {
        return config('laporan.warna_status.'.$this->status, 'secondary');
    }

    // URL foto laporan, atau null jika tidak ada foto
    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    // Hapus file foto dari storage (kalau ada)
    public function hapusFoto(): void
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            Storage::disk('public')->delete($this->foto);
        }
    }

    // Filter status & pencarian untuk daftar laporan admin (web & API)
    public function scopeSaring(Builder $query, Request $request): void
    {
        $status = $request->input('status');

        if ($status && array_key_exists($status, config('laporan.status'))) {
            $query->where('status', $status);
        }

        if ($request->filled('cari')) {
            $cari = $request->input('cari');

            $query->where(function (Builder $subQuery) use ($cari) {
                $subQuery->where('judul', 'like', '%'.$cari.'%')
                    ->orWhere('lokasi', 'like', '%'.$cari.'%')
                    ->orWhereHas('user', function (Builder $userQuery) use ($cari) {
                        $userQuery->where('name', 'like', '%'.$cari.'%');
                    });
            });
        }
    }

    // Bentuk data laporan untuk respons JSON (API)
    public function dataApi(bool $denganPelapor = false): array
    {
        $data = [
            'id' => $this->id,
            'judul' => $this->judul,
            'kategori' => $this->kategori,
            'lokasi' => $this->lokasi,
            'deskripsi' => $this->deskripsi,
            'foto_url' => $this->fotoUrl(),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'tanggapan' => $this->tanggapan,
            'bisa_diubah' => $this->bisaDiubahPelapor(),
            'dibuat' => $this->created_at->toDateTimeString(),
            'diperbarui' => $this->updated_at->toDateTimeString(),
        ];

        if ($denganPelapor) {
            $data['pelapor'] = $this->user->dataApi();
        }

        return $data;
    }
}
