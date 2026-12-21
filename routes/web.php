<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Route;


Route::view('/', 'home')->name('home');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::resource('laporan', LaporanController::class);


    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
});


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/{laporan}', [AdminController::class, 'detailLaporan'])->name('laporan.show');
    Route::patch('/laporan/{laporan}', [AdminController::class, 'updateStatus'])->name('laporan.update');
    Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna.index');
});
