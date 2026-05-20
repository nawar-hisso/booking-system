<?php

namespace App\Services;

use App\Models\Hotel;
use App\Repositories\Contracts\HotelRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class HotelService
{
    public function __construct(
        private readonly HotelRepositoryInterface $hotels,
    ) {
    }

    public function list(?string $city, ?int $rating, int $perPage = 10): LengthAwarePaginator
    {
        return $this->hotels->paginate($city, $rating, $perPage);
    }

    public function create(array $data): Hotel
    {
        $hotel = $this->hotels->create($data);

        // adding a hotel can change search results, so drop the search cache
        SearchService::flushCache();

        return $hotel;
    }

    public function update(Hotel $hotel, array $data): Hotel
    {
        $updated = $this->hotels->update($hotel, $data);

        SearchService::flushCache();

        return $updated;
    }

    public function delete(Hotel $hotel): void
    {
        $this->hotels->delete($hotel);

        SearchService::flushCache();
    }

    public function totalCount(): int
    {
        return $this->hotels->totalCount();
    }
}
