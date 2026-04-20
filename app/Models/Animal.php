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

     public function rescue(): BelongsTo
    {
        return $this->belongsTo(RescueCase::class ,'rescue_id');
    }

}
