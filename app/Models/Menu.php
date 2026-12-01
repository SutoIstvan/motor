<?php

namespace App\Models;

use App\Support\CatalogCache;
use Coderflex\Laravisit\Concerns\CanVisit;
use Coderflex\Laravisit\Concerns\HasVisits;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model implements CanVisit
{
    use HasFactory;
    use HasVisits;

    protected $fillable = ['title', 'url', 'is_visible'];

    protected static function booted(): void
    {
        static::saved(fn () => CatalogCache::forgetMenus());
        static::deleted(fn () => CatalogCache::forgetMenus());
    }
}
