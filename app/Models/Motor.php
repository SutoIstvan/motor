<?php

namespace App\Models;

use App\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Images;
use App\Models\Category;
use App\Support\CatalogCache;
use Coderflex\Laravisit\Concerns\CanVisit;
use Coderflex\Laravisit\Concerns\HasVisits;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Motor extends Model implements CanVisit
{
    use HasFactory;
    use SoftDeletes;
    use HasVisits;

    protected $fillable = [ 'name' ,
                            'price' ,
                            'discount_price' ,
                            'description' ,
                            'short_description',
                            'cylinders',
                            'cylinders_cm3',
                            'year',
                            'km',
                            'performance',
                            'condition',
                            'top',
                            'driver_license',
                            'main_image',
                            'video',
                            'images_id',
                            'category_id',
                            'brand_id',
                            'notify_subscribers_at',
                            'subscribers_notified_at',
                        ];

    protected $casts = [
        'notify_subscribers_at' => 'datetime',
        'subscribers_notified_at' => 'datetime',
    ];

    // public function images()
    // {
    //     return $this->belongsToMany(Images::class);
    // }

    protected static function booted(): void
    {
        // счётчики мотоциклов у брендов/категорий в фильтре каталога закешированы
        $flush = fn () => CatalogCache::forgetMotorCounts();

        static::saved($flush);
        static::deleted($flush);
        static::restored($flush);
        static::forceDeleted($flush);
    }

    public function images()
    {
        return $this->hasMany(Images::class);
    }

    /** Подписчики, следящие за ценой (Árfigyelés). */
    public function watches()
    {
        return $this->hasMany(MotorWatch::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function scopeFilter(Builder $builder, QueryFilter $filter){
        return $filter->apply($builder);
    }

    /**
     * ЧПУ для ссылок: /motor/123-honda-cbr600rr.
     * ID в начале остаётся главным ключом (стабилен при переименовании),
     * имя добавляется для поисковиков и людей.
     */
    public function getRouteKey()
    {
        $slug = Str::limit(Str::slug((string) $this->name), 80, '');
        $slug = rtrim($slug, '-');

        return $slug !== '' ? $this->getKey() . '-' . $slug : (string) $this->getKey();
    }

    /** Принимает и старый формат "/motor/123", и новый "/motor/123-honda-cbr600rr". */
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        $id = self::idFromRouteKey($value);

        return $id ? $this->where($this->getKeyName(), $id)->first() : null;
    }

    /** То же для маршрутов с ->withTrashed() (архив в админке). */
    public function resolveSoftDeletableRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveSoftDeletableRouteBinding($value, $field);
        }

        $id = self::idFromRouteKey($value);

        return $id ? $this->withTrashed()->where($this->getKeyName(), $id)->first() : null;
    }

    private static function idFromRouteKey($value): ?int
    {
        return preg_match('/^(\d+)(?:-|$)/', (string) $value, $m) ? (int) $m[1] : null;
    }

    /**
     * Мотоциклы для блоков «Hasonló motorok» и страницы 404.
     * Если $motor задан: сначала та же категория, затем тот же бренд, затем ближайшие по цене
     * ($motor может быть и проданным/архивным). Без $motor — последние добавленные.
     * Без поля description (оно большое и в карточке не нужно).
     */
    public static function suggestionsFor(?self $motor, int $limit = 4)
    {
        $query = static::query()
            ->select(['id', 'name', 'price', 'discount_price', 'year', 'cylinders_cm3', 'km', 'performance', 'main_image', 'created_at', 'updated_at']);

        if ($motor) {
            $query->where('id', '!=', $motor->id)
                ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$motor->category_id])
                ->orderByRaw('CASE WHEN brand_id = ? THEN 0 ELSE 1 END', [$motor->brand_id])
                ->orderByRaw('ABS(price - ?)', [(float) $motor->price]);
        } else {
            $query->latest();
        }

        return $query->take($limit)->get();
    }

    /** Текст для <meta name="description">: без HTML, не длиннее 160 символов. */
    public function metaDescription(): string
    {
        $text = trim((string) $this->short_description) ?: strip_tags((string) $this->description);

        return Str::limit(Str::squish(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')), 160);
    }
}
