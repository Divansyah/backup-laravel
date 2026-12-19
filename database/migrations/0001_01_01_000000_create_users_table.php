<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel users untuk menyimpan akun pengguna.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // Peran pengguna: mahasiswa, staff, karyawan, atau admin
            $table->string('role')->default('mahasiswa');

            // NIM / NIP / nomor karyawan (boleh kosong)
            $table->string('nomor_induk')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel users.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
