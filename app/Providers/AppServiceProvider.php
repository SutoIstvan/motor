<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

use App\Models\Motor;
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

        // Обычная 404 (любой несуществующий адрес): предлагаем последние мотоциклы.
        // Для /motor/... подборку уже передаёт HomeController::motorNotFound.
        // Меню для шапки (layouts.nav) — в обычных страницах его передают контроллеры.
        // 'errors::404' — так Laravel называет шаблон, когда сам рендерит ошибку.
        View::composer(['errors.404', 'errors::404'], function ($view) {
            try {
                if (! $view->offsetExists('menus')) {
                    $view->with('menus', CatalogCache::menus());
                }
                if (! $view->offsetExists('suggestedMotors')) {
                    $view->with('suggestedMotors', Motor::suggestionsFor(null, 8));
                }
            } catch (\Throwable $e) {
                // страница ошибки не должна падать, даже если недоступна БД
                report($e);
            }
        });
    }
}
