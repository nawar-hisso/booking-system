<?php

namespace App\Http\Resources\Search;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AvailableRoomResource extends JsonResource
{
    /**
     * the search service attaches `nights` and `total_price` to each room
     * as virtual attributes before the resource is built.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price_per_night' => (float) $this->price_per_night,
            'max_occupancy' => (int) $this->max_occupancy,
            'available_rooms' => (int) $this->available_rooms,
            'nights' => (int) $this->nights,
            'total_price' => (float) $this->total_price,
        ];
    }
}
