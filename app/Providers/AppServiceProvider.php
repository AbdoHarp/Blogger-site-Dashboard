<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Categories marked "Show in navbar" appear in the site's top menu.
        View::composer('layouts.inc.frontendnavbar', function ($view) {
            $view->with('navbar_categories', Category::published()
                ->where('navbar_status', 1)
                ->orderBy('name')
                ->get());
        });
    }
}
