<?php

namespace App\Models;

use App\Models\RescueCase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Animal extends Model
{
    protected $fillable = [
        'tagcode',
        'species',
        'gender',
        'estimated_age',
        'health_status',
        'rescue_id',
        'current_status',
        'image'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Find the latest animal to get the next number
            $latest = static::latest()->first();

            // If no records exist, start at 1. Otherwise, increment the last ID
            $nextId = $latest ? $latest->id + 1 : 1;

            // Formats as ANI-0001
            $model->tagcode = 'ANI-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        });
    }

    public function rescue(): BelongsTo
    {
        return $this->belongsTo(RescueCase::class, 'rescue_id');
    }
}
