<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Cek email & password. "remember" = centang "ingat saya"
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate(); // amankan session setelah login

            return redirect()
                ->intended(route('dashboard'))
                ->with('sukses', 'Selamat datang, '.Auth::user()->name.'!');
        }

        // 3. Kalau gagal, kembalikan ke form dengan pesan error
        throw ValidationException::withMessages([
            'email' => 'Email atau password yang dimasukkan salah.',
        ]);
    }

    /**
     * Tampilkan halaman pendaftaran.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran pengguna baru (mahasiswa / staff / karyawan).
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            // Admin tidak boleh mendaftar sendiri, hanya 3 peran ini
            'role' => ['required', Rule::in(config('laporan.role_pendaftaran'))],
            'nomor_induk' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Password otomatis di-hash oleh cast 'hashed' di model User
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('sukses', 'Pendaftaran berhasil. Selamat datang, '.$user->name.'!');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('sukses', 'Kamu sudah keluar dari akun.');
    }
}
