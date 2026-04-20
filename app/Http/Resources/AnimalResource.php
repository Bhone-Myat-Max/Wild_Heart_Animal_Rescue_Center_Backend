<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnimalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'tagcode' => $this->tagcode,
            'species' => $this->species,
            'gender' => $this->gender,
            'estimated_age' => $this->estimated_age,
            'health_status' => $this->health_status,
            'rescue_id' => $this->rescue_id,
            'current_status' => $this->current_status,
            'image' => asset('AnimalImages/' . $this->image),
            // 'status' => $this->status === 1 ? "Active" : "Expired",


        ];
    }
}
