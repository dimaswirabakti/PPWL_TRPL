<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // Pertemuan 12: limiter bernama, dipakai lewat middleware throttle:nama.
        // Counter disimpan di cache dan dihitung terpisah per nama limiter dan per IP.
        RateLimiter::for('portfolio-api', fn (Request $request): Limit => Limit::perMinute(60)->by($request->ip()));

        // Form contact publik: maksimal 3 kiriman per menit per IP
        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinute(3)->by($request->ip()));
    }
}
