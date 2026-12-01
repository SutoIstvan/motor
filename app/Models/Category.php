<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Motor;
use App\Support\CatalogCache;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    protected static function booted(): void
    {
        static::saved(fn () => CatalogCache::forgetMotorCounts());
        static::deleted(fn () => CatalogCache::forgetMotorCounts());
    }

    public function motorcycles()
    {
        return $this->hasMany(Motor::class);
    }

}
