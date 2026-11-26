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
        // Panjang string bawaan aman untuk semua versi MySQL/MariaDB
        Schema::defaultStringLength(191);

        // Tampilan pagination memakai Bootstrap 5
        Paginator::useBootstrapFive();
    }
}
