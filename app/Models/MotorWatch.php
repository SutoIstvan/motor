<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** «Árfigyelés»: подписчик следит за ценой мотоцикла. */
class MotorWatch extends Model
{
    protected $fillable = ['subscriber_id', 'motor_id', 'reference_price', 'last_notified_at'];

    protected $casts = [
        'last_notified_at' => 'datetime',
    ];

    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }

    public function motor()
    {
        // проданный мотоцикл в архиве (soft delete) — нужен для письма «eladva»
        return $this->belongsTo(Motor::class)->withTrashed();
    }
}
