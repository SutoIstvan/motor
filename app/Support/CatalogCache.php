<?php

namespace App\Support;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Facades\Cache;

/**
 * Кеш редко меняющихся данных для публичных страниц.
 * Сбрасывается событиями моделей (см. booted() в Motor, Brand, Category, Menu, Banner),
 * TTL — страховка на случай массовых обновлений в обход Eloquent.
 */
class CatalogCache
{
    private const TTL = 3600;

    public static function menus()
    {
        return Cache::remember('catalog.menus', self::TTL, fn () => Menu::all());
    }

    /** Бренды с количеством мотоциклов (без удалённых в архив). */
    public static function brands()
    {
        return Cache::remember('catalog.brands', self::TTL, fn () => Brand::withCount('motorcycles')->orderBy('name', 'asc')->get());
    }

    /** Категории с количеством мотоциклов (без удалённых в архив). */
    public static function categories()
    {
        return Cache::remember('catalog.categories', self::TTL, fn () => Category::withCount('motorcycles')->get());
    }

    public static function banner()
    {
        // false вместо null, чтобы кешировалось и отсутствие баннера
        $banner = Cache::remember('catalog.banner', self::TTL, fn () => Banner::first() ?? false);

        return $banner ?: null;
    }

    public static function forgetMotorCounts(): void
    {
        Cache::forget('catalog.brands');
        Cache::forget('catalog.categories');
    }

    public static function forgetMenus(): void
    {
        Cache::forget('catalog.menus');
    }

    public static function forgetBanner(): void
    {
        Cache::forget('catalog.banner');
    }
}
