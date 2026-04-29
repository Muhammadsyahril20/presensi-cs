<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- Tambahkan baris ini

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
        // Paksa Laravel selalu pakai HTTPS (Wajib untuk Ngrok / Vercel)
        if (request()->server('HTTP_X_FORWARDED_PROTO') == 'https' || env('APP_ENV') != 'local') {
            URL::forceScheme('https');
        }
        
        // Atau kalau mau paling aman dan gampang, langsung tulis begini aja untuk bypass Ngrok:
        URL::forceScheme('https');
    }
}