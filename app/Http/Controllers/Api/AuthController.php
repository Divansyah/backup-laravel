<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Daftar akun baru (mahasiswa/staff/karyawan) dan langsung dapat token
    public function register(RegisterRequest $request)
    {
        $user = User::create($request->validated());
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Pendaftaran berhasil.',
            'token' => $token,
            'user' => $user->dataApi(),
        ], 201);
    }

    // Login dengan email & password, lalu dapatkan token
    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password yang dimasukkan salah.',
            ], 401);
        }

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $user->createToken('api-token')->plainTextToken,
            'user' => $user->dataApi(),
        ]);
    }

    // Data pengguna yang sedang login (pemilik token)
    public function profil(Request $request)
    {
        return response()->json(['user' => $request->user()->dataApi()]);
    }

    // Logout: hapus token yang sedang dipakai
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }
}
