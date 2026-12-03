<?php

namespace App\Providers;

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
        // Breeze memakai Tailwind untuk link pagination; proyek ini Bootstrap,
        // jadi tampilan pagination diarahkan ke versi Bootstrap 5.
        Paginator::useBootstrapFive();
    }
}
