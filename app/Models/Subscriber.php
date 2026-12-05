<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Подписчик рассылки. Логина нет: все ссылки в письмах (отписка, настройки)
 * работают по секретному token.
 */
class Subscriber extends Model
{
    protected $fillable = [
        'email',
        'wants_new_motors',
        'brand_ids',
        'category_ids',
        'max_price',
        'source',
        'consent_at',
        'consent_ip',
        'unsubscribed_at',
    ];

    protected $casts = [
        'wants_new_motors' => 'boolean',
        'brand_ids' => 'array',
        'category_ids' => 'array',
        'max_price' => 'integer',
        'consent_at' => 'datetime',
        'unsubscribed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $subscriber) {
            $subscriber->token ??= Str::random(48);
        });
    }

    public function watches()
    {
        return $this->hasMany(MotorWatch::class);
    }

    public function logs()
    {
        return $this->hasMany(NewsletterLog::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('unsubscribed_at');
    }

    public function isActive(): bool
    {
        return $this->unsubscribed_at === null;
    }

    public function hasFilters(): bool
    {
        return !empty($this->brand_ids) || !empty($this->category_ids) || $this->max_price;
    }

    /** Подходит ли мотоцикл под «сохранённый поиск» подписчика. */
    public function matches(Motor $motor): bool
    {
        if (!empty($this->brand_ids) && !in_array((int) $motor->brand_id, array_map('intval', $this->brand_ids), true)) {
            return false;
        }

        if (!empty($this->category_ids) && !in_array((int) $motor->category_id, array_map('intval', $this->category_ids), true)) {
            return false;
        }

        if ($this->max_price && (int) $motor->price > $this->max_price) {
            return false;
        }

        return true;
    }

    public function unsubscribeUrl(): string
    {
        return route('newsletter.unsubscribe', $this->token);
    }

    public function oneClickUnsubscribeUrl(): string
    {
        return route('newsletter.unsubscribe.oneclick', $this->token);
    }

    public function preferencesUrl(): string
    {
        return route('newsletter.preferences', $this->token);
    }

    /** Отписка от всего: рассылки и слежения за ценами. */
    public function unsubscribe(): void
    {
        $this->watches()->delete();
        $this->forceFill(['unsubscribed_at' => now(), 'wants_new_motors' => false])->save();
    }

    public static function normalizeEmail(string $email): string
    {
        return Str::lower(trim($email));
    }
}
