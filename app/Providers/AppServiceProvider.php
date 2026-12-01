<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

use App\Support\CatalogCache;
use Illuminate\Support\Facades\View;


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
        Paginator::useBootstrap();

        // Раньше composer был на '*' и делал Banner::first() для каждого шаблона и partial.
        // $banner используется только в layouts.banner, данные берутся из кеша.
        View::composer('layouts.banner', function ($view) {
            $view->with('banner', CatalogCache::banner());
        });
    }
}
