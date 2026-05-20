<?php

namespace App\Services;

use App\Models\Room;
use App\Repositories\Contracts\RoomRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoomService
{
    public function __construct(
        private readonly RoomRepositoryInterface $rooms,
    ) {
    }

    public function list(?int $hotelId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->rooms->paginate($hotelId, $perPage);
    }

    public function create(array $data): Room
    {
        $room = $this->rooms->create($data);

        // a new room can change search results, so drop the search cache
        SearchService::flushCache();

        return $room;
    }

    public function update(Room $room, array $data): Room
    {
        $updated = $this->rooms->update($room, $data);

        SearchService::flushCache();

        return $updated;
    }

    public function delete(Room $room): void
    {
        $this->rooms->delete($room);

        SearchService::flushCache();
    }

    public function totalCount(): int
    {
        return $this->rooms->totalCount();
    }

    public function totalAvailableCount(): int
    {
        return $this->rooms->totalAvailableCount();
    }
}
