<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    protected $guarded = [];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Get settings for the current context (first restaurant as fallback).
     */
    public static function s()
    {
        return self::first() ?? new self(['site_name' => config('app.name', 'Gourmet Haven')]);
    }
}
