<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Fuerza a Laravel a generar todos los assets, rutas y redirecciones bajo HTTPS
        if (config('app.env') === 'production' || config('app.env') === 'local') {
            URL::forceScheme('https');
        }
    }
}
