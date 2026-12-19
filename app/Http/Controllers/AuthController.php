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
    // Tampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(LoginRequest $request)
    {
        if (Auth::attempt($request->validated(), $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Admin diarahkan ke Semua Laporan, pelapor ke Laporan Saya
            $tujuan = Auth::user()->isAdmin() ? 'admin.laporan.index' : 'laporan.index';

            return redirect()->intended(route($tujuan))
                ->with('sukses', 'Selamat datang, '.Auth::user()->name.'!');
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password yang dimasukkan salah.',
        ]);
    }

    // Tampilkan halaman pendaftaran
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses pendaftaran pengguna baru (mahasiswa/staff/karyawan)
    public function register(RegisterRequest $request)
    {
        $user = User::create($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('laporan.index')
            ->with('sukses', 'Pendaftaran berhasil. Selamat datang, '.$user->name.'!');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('sukses', 'Kamu sudah keluar dari akun.');
    }
}
