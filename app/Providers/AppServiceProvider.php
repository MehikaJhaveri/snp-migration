<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\SiteIdentity;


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
        View::composer(['header', 'sidebar'], function ($view)
        {
            $site = SiteIdentity::latest()->first(); // or SiteIdentity::find(1);
            $view->with('site', $site);
        });
    }
}
