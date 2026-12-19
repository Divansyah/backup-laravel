<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware 'admin' untuk membatasi halaman khusus admin
        $middleware->alias(['admin' => EnsureUserIsAdmin::class]);

        // Tamu diarahkan ke login; pengguna yang sudah login diarahkan sesuai perannya
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->isAdmin()
            ? route('admin.laporan.index')
            : route('laporan.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Semua error di /api/... selalu dikirim sebagai JSON (401, 403, 422, dll)
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })
    ->create();
