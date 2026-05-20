<?php

namespace App\Repositories\Eloquent;

use App\Models\Hotel;
use App\Repositories\Contracts\HotelRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class HotelRepository implements HotelRepositoryInterface
{
    public function paginate(?string $city, ?int $rating, int $perPage): LengthAwarePaginator
    {
        return Hotel::query()
            ->when($city, fn ($q, $c) => $q->where('city', $c))
            ->when($rating, fn ($q, $r) => $q->where('rating', $r))
            ->withCount('rooms')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function availableInCity(string $city, int $guests): Collection
    {
        return Hotel::query()
            ->where('city', $city)
            ->whereHas('rooms', fn ($q) => $q
                ->where('max_occupancy', '>=', $guests)
                ->where('available_rooms', '>', 0))
            ->with(['rooms' => fn ($q) => $q
                ->where('max_occupancy', '>=', $guests)
                ->where('available_rooms', '>', 0)
                ->orderBy('price_per_night')])
            ->orderByDesc('rating')
            ->get();
    }

    public function create(array $attributes): Hotel
    {
        return Hotel::create($attributes);
    }

    public function update(Hotel $hotel, array $attributes): Hotel
    {
        $hotel->update($attributes);

        return $hotel->refresh();
    }

    public function delete(Hotel $hotel): void
    {
        // soft delete via the trait; cascade to rooms handled by the model
        $hotel->delete();
    }

    public function totalCount(): int
    {
        return Hotel::query()->count();
    }
}
