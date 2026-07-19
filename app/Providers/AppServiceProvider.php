<?php

namespace App\Providers;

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
        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
            \Illuminate\Support\Facades\URL::forceRootUrl(config('app.url'));
            
            // Force the Request to exactly match APP_URL to avoid signature mismatch
            request()->server->set('HTTPS', 'on');
            request()->server->set('HTTP_HOST', parse_url(config('app.url'), PHP_URL_HOST));
            request()->server->set('SERVER_PORT', 443);
        }
    }
}
