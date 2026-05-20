<?php

use App\Models\Hotel;
use App\Models\Room;

it('returns hotels with available rooms and computed total prices', function () {
    $hotel = Hotel::factory()->create(['city' => 'Paris']);
    Room::factory()->for($hotel)->create([
        'name' => 'King',
        'price_per_night' => 100,
        'max_occupancy' => 2,
        'available_rooms' => 3,
    ]);

    $response = $this->getJson('/api/search?city=Paris&checkin_date=2026-06-01&checkout_date=2026-06-04&guests=2');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.city', 'Paris')
        ->assertJsonPath('data.0.available_rooms.0.nights', 3)
        ->assertJsonPath('data.0.available_rooms.0.total_price', 300);
});

it('validates search input', function () {
    $this->getJson('/api/search?city=Paris&checkin_date=2026-06-05&checkout_date=2026-06-01&guests=2')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['checkout_date']);
});

it('returns an empty list when nothing matches', function () {
    $this->getJson('/api/search?city=Atlantis&checkin_date=2026-06-01&checkout_date=2026-06-02&guests=1')
        ->assertOk()
        ->assertJsonCount(0, 'data');
});
