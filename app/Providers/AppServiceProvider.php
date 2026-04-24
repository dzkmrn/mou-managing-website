<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\LegalitasSpktor;
use App\Observers\LegalitasSpktorObserver;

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
        LegalitasSpktor::observe(LegalitasSpktorObserver::class);
        LegalitasSpktor::observe(LegalitasSpkTorObserver::class);
    }
}
