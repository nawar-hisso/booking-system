<?php

use App\Models\Hotel;
use App\Models\Room;
use App\Services\SearchService;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();
    $this->search = app(SearchService::class);
});

it('returns only hotels in the requested city', function () {
    $paris = Hotel::factory()->create(['city' => 'Paris', 'country' => 'France']);
    $london = Hotel::factory()->create(['city' => 'London', 'country' => 'United Kingdom']);

    Room::factory()->for($paris)->create([
        'max_occupancy' => 4, 'available_rooms' => 3, 'price_per_night' => 100,
    ]);
    Room::factory()->for($london)->create([
        'max_occupancy' => 4, 'available_rooms' => 3, 'price_per_night' => 100,
    ]);

    $results = $this->search->find([
        'city' => 'Paris',
        'checkin_date' => '2026-06-01',
        'checkout_date' => '2026-06-04',
        'guests' => 2,
    ]);

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($paris->id);
});

it('excludes rooms below the requested occupancy', function () {
    $hotel = Hotel::factory()->create(['city' => 'Paris']);

    Room::factory()->for($hotel)->create([
        'name' => 'Single',  'max_occupancy' => 1, 'available_rooms' => 5, 'price_per_night' => 80,
    ]);
    Room::factory()->for($hotel)->create([
        'name' => 'Double',  'max_occupancy' => 2, 'available_rooms' => 5, 'price_per_night' => 120,
    ]);

    $results = $this->search->find([
        'city' => 'Paris',
        'checkin_date' => '2026-06-01',
        'checkout_date' => '2026-06-03',
        'guests' => 2,
    ]);

    $rooms = $results->first()->rooms;
    expect($rooms)->toHaveCount(1)
        ->and($rooms->first()->name)->toBe('Double');
});

it('excludes rooms with zero availability', function () {
    $hotel = Hotel::factory()->create(['city' => 'Paris']);

    Room::factory()->for($hotel)->create([
        'name' => 'Sold out', 'max_occupancy' => 4, 'available_rooms' => 0, 'price_per_night' => 100,
    ]);
    Room::factory()->for($hotel)->create([
        'name' => 'Open',     'max_occupancy' => 4, 'available_rooms' => 2, 'price_per_night' => 100,
    ]);

    $results = $this->search->find([
        'city' => 'Paris',
        'checkin_date' => '2026-06-01',
        'checkout_date' => '2026-06-03',
        'guests' => 2,
    ]);

    $rooms = $results->first()->rooms;
    expect($rooms)->toHaveCount(1)
        ->and($rooms->first()->name)->toBe('Open');
});

it('drops hotels whose rooms are all filtered out', function () {
    $hotel = Hotel::factory()->create(['city' => 'Paris']);
    Room::factory()->for($hotel)->create([
        'max_occupancy' => 1, 'available_rooms' => 0, 'price_per_night' => 100,
    ]);

    $results = $this->search->find([
        'city' => 'Paris',
        'checkin_date' => '2026-06-01',
        'checkout_date' => '2026-06-03',
        'guests' => 2,
    ]);

    expect($results)->toBeEmpty();
});

it('computes total_price as price_per_night times nights', function () {
    $hotel = Hotel::factory()->create(['city' => 'Paris']);
    Room::factory()->for($hotel)->create([
        'max_occupancy' => 4, 'available_rooms' => 3, 'price_per_night' => 150,
    ]);

    $results = $this->search->find([
        'city' => 'Paris',
        'checkin_date' => '2026-06-01',
        'checkout_date' => '2026-06-04', // 3 nights
        'guests' => 2,
    ]);

    $room = $results->first()->rooms->first();
    expect($room->nights)->toBe(3)
        ->and($room->total_price)->toBe(450.0);
});

it('caches the result so the repository is not hit twice', function () {
    $hotel = Hotel::factory()->create(['city' => 'Paris']);
    Room::factory()->for($hotel)->create([
        'max_occupancy' => 2, 'available_rooms' => 1, 'price_per_night' => 100,
    ]);

    $criteria = [
        'city' => 'Paris',
        'checkin_date' => '2026-06-01',
        'checkout_date' => '2026-06-02',
        'guests' => 2,
    ];

    $first = $this->search->find($criteria);

    // delete the hotel directly so the DB no longer has a match.
    // if the second call hits cache, we should still see the original hotel.
    Hotel::query()->delete();

    $second = $this->search->find($criteria);

    expect($second)->toHaveCount(1)
        ->and($second->first()->id)->toBe($first->first()->id);
});
