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
        RateLimiter::for('macho-operational', function (Request $request) {
            $actor = $request->user()?->id ?: $request->ip();
            $route = $request->route()?->getName() ?: $request->path();

            return Limit::perMinute(10)->by($actor.'|'.$route.'|'.$request->ip());
        });
    }
}
