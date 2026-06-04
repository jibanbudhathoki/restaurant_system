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
        if (!app()->runningInConsole()) {
            \Illuminate\Support\Facades\URL::forceRootUrl(request()->getSchemeAndHttpHost());
            
            $host = request()->getHost();
            $mainDomain = parse_url(config('app.url'), PHP_URL_HOST);
            
            if (str_ends_with($host, '.' . $mainDomain)) {
                $tenant = str_replace('.' . $mainDomain, '', $host);
                \Illuminate\Support\Facades\URL::defaults(['tenant' => $tenant]);
            }
        }
    }
}
