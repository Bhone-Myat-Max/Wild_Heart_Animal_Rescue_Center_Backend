<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RescueMissionResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'target_amount' => $this->target_amount,
            'raised_amount' => $this->raised_amount,
            'image_url' => asset('RescueMissionImages/' . $this->image_url),
            'status' => $this->status,
        ];
    }
}
