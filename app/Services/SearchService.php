<?php

namespace App\Services;

use App\Repositories\Contracts\HotelRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SearchService
{
    private const CACHE_TTL_MINUTES = 5;
    private const CACHE_KEY_PREFIX = 'search:';

    public function __construct(
        private readonly HotelRepositoryInterface $hotels,
    ) {
    }

    /**
     * find hotels in a city with rooms that fit the guests and stay window.
     * each room gets a `nights` and `total_price` virtual attribute.
     */
    public function find(array $criteria): Collection
    {
        $city = (string) $criteria['city'];
        $checkin = Carbon::parse($criteria['checkin_date'])->startOfDay();
        $checkout = Carbon::parse($criteria['checkout_date'])->startOfDay();
        $guests = (int) $criteria['guests'];

        $nights = (int) max(1, $checkin->diffInDays($checkout));

        $cacheKey = self::cacheKey($city, $checkin->toDateString(), $checkout->toDateString(), $guests);

        $fetch = fn () => $this->hotels->availableInCity($city, $guests);
        $ttl = now()->addMinutes(self::CACHE_TTL_MINUTES);

        // try tagged cache first (redis supports it). fall back to a plain key
        // when the driver doesn't support tags (file/database etc).
        try {
            $hotels = Cache::tags(['search'])->remember($cacheKey, $ttl, $fetch);
        } catch (\BadMethodCallException) {
            $hotels = Cache::remember($cacheKey, $ttl, $fetch);
        }

        // attach nights + total_price to each room so the resource can read them
        $hotels->each(function ($hotel) use ($nights) {
            $hotel->rooms->each(function ($room) use ($nights) {
                $room->nights = $nights;
                $room->total_price = round((float) $room->price_per_night * $nights, 2);
            });
        });

        return $hotels;
    }

    public static function flushCache(): void
    {
        // tagged cache works on redis. for other drivers we fall back to a no-op
        // because the cache key is salted by full query and TTL is short.
        try {
            Cache::tags(['search'])->flush();
        } catch (\BadMethodCallException) {
            // current cache driver doesn't support tags — that's fine
        }
    }

    public static function cacheKey(string $city, string $checkin, string $checkout, int $guests): string
    {
        return self::CACHE_KEY_PREFIX.sha1(implode('|', [
            mb_strtolower($city),
            $checkin,
            $checkout,
            $guests,
        ]));
    }
}
