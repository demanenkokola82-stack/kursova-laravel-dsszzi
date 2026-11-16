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
        // Власний шаблон пагінації в стилі застосунку.
        \Illuminate\Pagination\Paginator::defaultView('partials.pagination');
    }
}
