<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    // Cek apakah pengguna yang login adalah admin kampus
    public function handle(Request $request, Closure $next): Response
    {
        // Kalau bukan admin, tampilkan pesan tidak punya akses
        abort_unless($request->user()?->isAdmin(), 403, 'Halaman ini hanya bisa diakses oleh Admin Kampus.');

        // Kalau admin, lanjutkan ke halaman berikutnya
        return $next($request);
    }
}