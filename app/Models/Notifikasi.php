<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{

    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'laporan_id', 'pesan', 'dibaca'];

    protected $casts = [
        'dibaca' => 'boolean',
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }


    public function milik(User $user): bool
    {
        return $this->user_id === $user->id;
    }


    public static function laporanBaru(Laporan $laporan, User $pelapor): void
    {
        $daftarAdmin = User::where('role', 'admin')->where('id', '!=', $pelapor->id)->get();

        foreach ($daftarAdmin as $admin) {
            static::create([
                'user_id' => $admin->id,
                'laporan_id' => $laporan->id,
                'pesan' => 'Laporan baru: "'.$laporan->judul.'" dari '.$pelapor->name.'.',
            ]);
        }
    }


    public static function statusDiubah(Laporan $laporan, User $pengubah): void
    {
        if ($laporan->user_id === $pengubah->id) {
            return;
        }

        $statusBerubah = $laporan->wasChanged('status');
        $tanggapanBerubah = $laporan->wasChanged('tanggapan');

        if (! $statusBerubah && ! $tanggapanBerubah) {
            return;
        }

        if ($statusBerubah) {
            $pesan = 'Status laporan "'.$laporan->judul.'" menjadi '.$laporan->statusLabel().'.';

            if ($tanggapanBerubah && filled($laporan->tanggapan)) {
                $pesan .= ' Ada tanggapan baru dari Admin Kampus.';
            }
        } else {
            $pesan = 'Tanggapan laporan "'.$laporan->judul.'" diperbarui oleh Admin Kampus.';
        }

        static::create([
            'user_id' => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'pesan' => $pesan,
        ]);
    }


    public function dataApi(): array
    {
        return [
            'id' => $this->id,
            'laporan_id' => $this->laporan_id,
            'judul_laporan' => $this->laporan?->judul,
            'pesan' => $this->pesan,
            'dibaca' => $this->dibaca,
            'dibuat' => $this->created_at->toDateTimeString(),
        ];
    }
}