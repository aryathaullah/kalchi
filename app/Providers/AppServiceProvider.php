<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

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
        // Deteksi N+1: kalau relasi dipanggil di dalam loop tanpa with(),
        // Laravel langsung error (hanya saat development, bukan production)
        Model::preventLazyLoading(! app()->isProduction());

        // Tampilan tombol pagination pakai template Bootstrap 5
        // (class-nya di-style sendiri di global.css karena web ini tidak pakai Bootstrap)
        Paginator::useBootstrapFive();
    }
}
