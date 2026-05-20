<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'name' => $this->name,
            'price_per_night' => (float) $this->price_per_night,
            'max_occupancy' => (int) $this->max_occupancy,
            'available_rooms' => (int) $this->available_rooms,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
