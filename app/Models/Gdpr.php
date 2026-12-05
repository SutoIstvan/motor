<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Adatkezelési tájékoztató (/gdpr), одна запись id=1, редактируется в админке. */
class Gdpr extends Model
{
    protected $fillable = ['title', 'content'];
}
