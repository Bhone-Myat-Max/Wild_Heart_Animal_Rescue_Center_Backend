<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VolunteerResource extends JsonResource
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
            'name' => $this->name,
            'skill' => $this->skill,
            'availability' => $this->availability,
            'phone' => $this->phone,
            'status' =>$this->status,
            'image' => asset('VolunteerImage/' . $this->image),
            // 'status' => $this->status === 1 ? "Active" : "Expired",


        ];
    }
}
