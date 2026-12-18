<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Tolak akses jika pengguna yang login bukan admin kampus.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kalau belum login atau bukan admin, tampilkan halaman 403
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Halaman ini hanya bisa diakses oleh Admin Kampus.');
        }

        return $next($request);
    }
}
