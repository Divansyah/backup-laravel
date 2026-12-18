<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom role dan nomor_induk ke tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Peran pengguna: mahasiswa, staff, karyawan, atau admin
            $table->string('role')->default('mahasiswa')->after('password');

            // NIM / NIP / nomor karyawan (boleh kosong)
            $table->string('nomor_induk')->nullable()->after('role');
        });
    }

    /**
     * Hapus kembali kolom yang ditambahkan.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nomor_induk']);
        });
    }
};
