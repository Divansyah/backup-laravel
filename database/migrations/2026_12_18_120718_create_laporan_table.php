<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{



    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();


            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('judul');
            $table->string('kategori');
            $table->string('lokasi');
            $table->text('deskripsi');


            $table->string('foto')->nullable();


            $table->string('status')->default('menunggu')->index();


            $table->text('tanggapan')->nullable();

            $table->timestamps();
        });
    }




    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
