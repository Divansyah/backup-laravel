<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tampilan halaman pagination memakai gaya Bootstrap 5
        Paginator::useBootstrapFive();

        // Nama bulan dan hari di tanggal menjadi bahasa Indonesia
        Carbon::setLocale('id');
    }
}
