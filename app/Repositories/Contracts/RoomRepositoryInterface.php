<?php

namespace App\Repositories\Contracts;

use App\Models\Room;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RoomRepositoryInterface
{
    public function paginate(?int $hotelId, int $perPage): LengthAwarePaginator;

    public function create(array $attributes): Room;

    public function update(Room $room, array $attributes): Room;

    public function delete(Room $room): void;

    public function totalCount(): int;

    public function totalAvailableCount(): int;
}
