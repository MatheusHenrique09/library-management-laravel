<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // O layout usa Bootstrap; sem isto a paginação sairia com o markup do Tailwind
        Paginator::useBootstrapFive();
    }
}
