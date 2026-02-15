<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;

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
        Model::unguard();
        Blade::if('techProfile', function () {
            return Auth::check() && Auth::user()->techProfile;
        });

        Blade::if('organizer', function () {
            return Auth::check() && Auth::user()->isOrganizer();
        });
    }
}
