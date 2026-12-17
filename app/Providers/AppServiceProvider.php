<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (str_contains(request()->getHost(), 'ngrok')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Panjang string bawaan aman untuk semua versi MySQL/MariaDB
        Schema::defaultStringLength(191);

        // Tampilan pagination memakai Bootstrap 5
        Paginator::useBootstrapFive();
    }
}
