<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Route;

// Halaman beranda
Route::view('/', 'home')->name('home');

// Halaman untuk tamu yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

// Halaman untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Otomatis membuat route: index, create, store, show, edit, update, destroy
    Route::resource('laporan', LaporanController::class);

    // "baca-semua" ditulis lebih dulu supaya tidak dianggap sebagai {notifikasi}
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
});

// Halaman khusus Admin Kampus (wajib login + role admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/{laporan}', [AdminController::class, 'detailLaporan'])->name('laporan.show');
    Route::patch('/laporan/{laporan}', [AdminController::class, 'updateStatus'])->name('laporan.update');
    Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna.index');
});
