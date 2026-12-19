<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\NotifikasiController;
use Illuminate\Support\Facades\Route;

// Semua alamat di file ini otomatis berawalan /api dan membalas JSON.
// Setelah login/daftar, kirim token di header: Authorization: Bearer <token>

// Bisa diakses tanpa token
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Wajib token (login dulu)
Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::get('/user', [AuthController::class, 'profil'])->name('user');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Otomatis membuat route: index, store, show, update (PUT/PATCH), destroy
    Route::apiResource('laporan', LaporanController::class);

    // "baca-semua" ditulis lebih dulu supaya tidak dianggap sebagai {notifikasi}
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');

    // Khusus Admin Kampus
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [AdminController::class, 'detailLaporan'])->name('laporan.show');
        Route::patch('/laporan/{laporan}', [AdminController::class, 'updateStatus'])->name('laporan.update');
        Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna.index');
    });
});
