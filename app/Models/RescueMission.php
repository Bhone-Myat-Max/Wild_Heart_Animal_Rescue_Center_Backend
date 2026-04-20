<?php

namespace App\Models;

use App\Models\Donation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RescueMission extends Model
{

protected $fillable = [
    'title',
    'description',
    'category',
    'target_amount',
    'raised_amount',
    'image_url',
    'status'
 ];


 public function donations(): HasMany
    {
        return $this->HasMany(Donation::class);
    }
}
