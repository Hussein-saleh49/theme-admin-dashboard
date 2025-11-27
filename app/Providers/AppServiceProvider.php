<?php

namespace App\Providers;


use Illuminate\Auth\Middleware\Authenticate as MiddlewareAuthenticate;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Pagination\Paginator;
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
        //
        MiddlewareAuthenticate::redirectUsing(function ($request) {
            return route('admin.login'); 
        });
        Paginator::useBootstrapFive();
    }
}
