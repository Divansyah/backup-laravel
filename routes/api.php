<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\NotifikasiController;
use Illuminate\Support\Facades\Route;





Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');


Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::get('/user', [AuthController::class, 'profil'])->name('user');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::apiResource('laporan', LaporanController::class);


    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');


    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [AdminController::class, 'detailLaporan'])->name('laporan.show');
        Route::patch('/laporan/{laporan}', [AdminController::class, 'updateStatus'])->name('laporan.update');
        Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna.index');
    });
});
