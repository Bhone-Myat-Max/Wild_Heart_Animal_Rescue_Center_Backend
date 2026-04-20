<?php

namespace App\Models;
use App\Models\RescueMission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'email',
        'phone',
        'rescue_mission_id',
        'purpose',
        'image'
    ];

    public function rescueMission(): BelongsTo
    {
        return $this->belongsTo(RescueMission::class);
    }
}


// protected $fillable = [
//     'title',
//     'description',
//     'category',
//     'target_amount',
//     'raised_amount',
//     'image_url',
//     'status'
//  ];


//  public function donations(): HasMany
//     {
//         return $this->HasMany(Donation::class);
//     }
