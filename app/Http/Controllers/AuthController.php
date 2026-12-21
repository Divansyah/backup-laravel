<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman untuk masuk ke akun
    public function showLogin()
    {
        return view('auth.login');
    }

    // Mengurus proses masuk ke akun
    public function login(LoginRequest $request)
    {
        // Mengecek apakah email dan password yang dimasukkan sudah benar
        if (Auth::attempt($request->validated(), $request->boolean('remember'))) {
            // Membuat sesi baru agar akun lebih aman
            $request->session()->regenerate();

            // Kalau yang masuk admin, arahkan ke halaman semua laporan
            // Kalau pengguna biasa, arahkan ke halaman laporan miliknya
            $tujuan = Auth::user()->isAdmin() ? 'admin.laporan.index' : 'laporan.index';

            // Membuka halaman tujuan dan menampilkan pesan selamat datang
            return redirect()->intended(route($tujuan))
                ->with('sukses', 'Selamat datang, '.Auth::user()->name.'!');
        }

        // Menampilkan pesan jika email atau password salah
        throw ValidationException::withMessages([
            'email' => 'Email atau password yang dimasukkan salah.',
        ]);
    }

    // Menampilkan halaman untuk membuat akun baru
    public function showRegister()
    {
        return view('auth.register');
    }

    // Mengurus proses pendaftaran akun pengguna baru
    public function register(RegisterRequest $request)
    {
        // Menyimpan data pengguna baru ke database
        $user = User::create($request->validated());

        // Langsung memasukkan pengguna ke akun yang baru dibuat
        Auth::login($user);

        // Membuat sesi baru agar akun lebih aman
        $request->session()->regenerate();

        // Mengarahkan pengguna ke halaman laporan dan menampilkan pesan berhasil
        return redirect()->route('laporan.index')
            ->with('sukses', 'Pendaftaran berhasil. Selamat datang, '.$user->name.'!');
    }

    // Mengurus proses keluar dari akun
    public function logout(Request $request)
    {
        // Mengeluarkan pengguna dari akun
        Auth::logout();

        // Menghapus sesi lama agar data login sebelumnya tidak digunakan lagi
        $request->session()->invalidate();

        // Membuat token keamanan baru
        $request->session()->regenerateToken();

        // Mengarahkan pengguna ke halaman utama dan menampilkan pesan berhasil keluar
        return redirect()->route('home')
            ->with('sukses', 'Kamu sudah keluar dari akun.');
    }
}