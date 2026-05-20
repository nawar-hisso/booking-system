<?php

use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('lists hotels with pagination', function () {
    Hotel::factory()->count(15)->create();

    $this->getJson('/api/hotels?per_page=5')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonStructure(['data', 'links', 'meta']);
});

it('filters hotels by city', function () {
    Hotel::factory()->create(['city' => 'Paris']);
    Hotel::factory()->create(['city' => 'London']);

    $this->getJson('/api/hotels?city=Paris')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.city', 'Paris');
});

it('rejects hotel creation without a token', function () {
    $this->postJson('/api/hotels', [
        'name' => 'X', 'city' => 'Paris', 'country' => 'France', 'rating' => 4,
    ])->assertStatus(401);
});

it('creates a hotel when authenticated', function () {
    Sanctum::actingAs($this->user);

    $this->postJson('/api/hotels', [
        'name' => 'My Hotel',
        'city' => 'Paris',
        'country' => 'France',
        'rating' => 4,
    ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'My Hotel');

    $this->assertDatabaseHas('hotels', ['name' => 'My Hotel', 'city' => 'Paris']);
});

it('validates hotel creation input', function () {
    Sanctum::actingAs($this->user);

    $this->postJson('/api/hotels', ['name' => '', 'rating' => 99])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'city', 'country', 'rating']);
});

it('creates a room and links it to a hotel', function () {
    Sanctum::actingAs($this->user);
    $hotel = Hotel::factory()->create();

    $this->postJson('/api/rooms', [
        'hotel_id' => $hotel->id,
        'name' => 'King Room',
        'price_per_night' => 199.99,
        'max_occupancy' => 2,
        'available_rooms' => 5,
    ])
        ->assertCreated()
        ->assertJsonPath('data.hotel_id', $hotel->id);

    $this->assertDatabaseHas('rooms', ['name' => 'King Room', 'hotel_id' => $hotel->id]);
});
