<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Laporan extends Model
{
    // Menggunakan tabel laporan di database
    protected $table = 'laporan';

    protected $fillable = ['user_id', 'judul', 'kategori', 'lokasi', 'deskripsi', 'foto', 'status', 'tanggapan'];

    // Mengambil data pengguna yang membuat laporan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Mengecek apakah laporan dibuat oleh pengguna tersebut
    public function milik(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    // Mengecek apakah laporan masih bisa diubah oleh pelapor
    public function bisaDiubahPelapor(): bool
    {
        return $this->status === 'menunggu';
    }

    // Mengambil nama status laporan
    public function statusLabel(): string
    {
        return config('laporan.status.'.$this->status, ucfirst((string) $this->status));
    }

    // Mengambil warna untuk tanda status laporan
    public function statusWarna(): string
    {
        return config('laporan.warna_status.'.$this->status, 'secondary');
    }

    // Mengambil alamat foto laporan
    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    // Menghapus foto laporan dari penyimpanan
    public function hapusFoto(): void
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            Storage::disk('public')->delete($this->foto);
        }
    }

    // Menyaring laporan berdasarkan status dan pencarian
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

    // Menyiapkan data laporan untuk dikirim melalui API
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
