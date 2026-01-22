<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;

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
        // Trust all proxies for ngrok and other reverse proxies (HEADER_X_FORWARDED_ALL = 31)
        Request::setTrustedProxies(['*'], 31);
    }
}
