<?php

namespace App\Repositories\Contracts;

use App\Models\Hotel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface HotelRepositoryInterface
{
    /**
     * paginated list of hotels with optional city/rating filters
     */
    public function paginate(?string $city, ?int $rating, int $perPage): LengthAwarePaginator;

    /**
     * hotels in a city that have at least one room matching guests, eager-loaded with those rooms
     *
     * @return Collection<int, Hotel>
     */
    public function availableInCity(string $city, int $guests): Collection;

    public function create(array $attributes): Hotel;

    public function update(Hotel $hotel, array $attributes): Hotel;

    public function delete(Hotel $hotel): void;

    public function totalCount(): int;
}
