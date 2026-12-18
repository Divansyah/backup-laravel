<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Umum
|--------------------------------------------------------------------------
*/

// Langsung tampilkan view 'home' (resources/views/home.blade.php)
Route::view('/', 'home')->name('home');

/*
|--------------------------------------------------------------------------
| Autentikasi (hanya untuk tamu yang belum login)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

/*
|--------------------------------------------------------------------------
| Halaman untuk pengguna yang sudah login (mahasiswa, staff, karyawan)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // /dashboard hanya mengarahkan ke halaman utama sesuai peran
    Route::get('/dashboard', [LaporanController::class, 'dashboard'])->name('dashboard');

    // Resource route otomatis membuat route:
    // laporan.index, laporan.create, laporan.store, laporan.show,
    // laporan.edit, laporan.update, laporan.destroy
    Route::resource('laporan', LaporanController::class);
});

/*
|--------------------------------------------------------------------------
| Halaman Admin Kampus (wajib login + role admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Halaman utama admin: statistik + daftar semua laporan
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [AdminController::class, 'detailLaporan'])->name('laporan.show');
        Route::patch('/laporan/{laporan}', [AdminController::class, 'updateStatus'])->name('laporan.update');

        Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna.index');
    });
