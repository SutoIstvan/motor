<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterLog extends Model
{
    public const UPDATED_AT = null;

    public const TYPE_NEW_MOTOR = 'new_motor';
    public const TYPE_PRICE_DROP = 'price_drop';
    public const TYPE_SOLD = 'sold';

    public const TYPE_LABELS = [
        self::TYPE_NEW_MOTOR => 'Új motor',
        self::TYPE_PRICE_DROP => 'Árcsökkenés',
        self::TYPE_SOLD => 'Eladva',
    ];

    protected $fillable = ['subscriber_id', 'motor_id', 'type'];

    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }
}
