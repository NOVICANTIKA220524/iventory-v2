<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // <-- WAJIB ADA DI SINI (DI ATAS CLASS)

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mengatur agar pagination Laravel otomatis menggunakan gaya Bootstrap 5
        Paginator::useBootstrapFive();
    }
}