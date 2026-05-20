<?php

namespace App\Repositories\Eloquent;

use App\Models\Room;
use App\Repositories\Contracts\RoomRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoomRepository implements RoomRepositoryInterface
{
    public function paginate(?int $hotelId, int $perPage): LengthAwarePaginator
    {
        return Room::query()
            ->when($hotelId, fn ($q, $id) => $q->where('hotel_id', $id))
            ->with('hotel:id,name,city')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): Room
    {
        return Room::create($attributes);
    }

    public function update(Room $room, array $attributes): Room
    {
        $room->update($attributes);

        return $room->refresh();
    }

    public function delete(Room $room): void
    {
        $room->delete();
    }

    public function totalCount(): int
    {
        return Room::query()->count();
    }

    public function totalAvailableCount(): int
    {
        return (int) Room::query()->sum('available_rooms');
    }
}
