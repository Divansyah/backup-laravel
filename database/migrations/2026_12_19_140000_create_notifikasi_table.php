<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel notifikasi untuk pemberitahuan di dalam aplikasi.
     */
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();

            // Penerima notifikasi. Jika user dihapus, notifikasinya ikut terhapus.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Laporan yang terkait. Jika laporan dihapus, notifikasinya ikut terhapus.
            $table->foreignId('laporan_id')->constrained('laporan')->cascadeOnDelete();

            // Isi pesan, contoh: Laporan baru: "Lampu mati" dari Budi.
            $table->text('pesan');

            // false = belum dibaca, true = sudah dibaca
            $table->boolean('dibaca')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel notifikasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
