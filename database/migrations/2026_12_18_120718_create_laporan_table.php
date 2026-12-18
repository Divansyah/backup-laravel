<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel laporan untuk menyimpan laporan kerusakan.
     */
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();

            // Pelapor (relasi ke tabel users). Jika user dihapus, laporannya ikut terhapus.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('judul');
            $table->string('kategori');
            $table->string('lokasi');
            $table->text('deskripsi');

            // Nama file foto di storage/app/public/laporan (boleh kosong)
            $table->string('foto')->nullable();

            // Status: menunggu, diproses, selesai, ditolak
            $table->string('status')->default('menunggu')->index();

            // Tanggapan / catatan dari admin kampus (boleh kosong)
            $table->text('tanggapan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel laporan.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
