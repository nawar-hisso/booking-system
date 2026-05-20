<?php

use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('updates a hotel via PUT when authenticated', function () {
    Sanctum::actingAs($this->user);
    $hotel = Hotel::factory()->create(['name' => 'Old name', 'rating' => 3]);

    $this->putJson("/api/hotels/{$hotel->id}", [
        'name' => 'New name',
        'rating' => 5,
    ])
        ->assertOk()
        ->assertJsonPath('data.id', $hotel->id)
        ->assertJsonPath('data.name', 'New name')
        ->assertJsonPath('data.rating', 5);

    $this->assertDatabaseHas('hotels', ['id' => $hotel->id, 'name' => 'New name', 'rating' => 5]);
});

it('accepts PATCH and partial payloads on update', function () {
    Sanctum::actingAs($this->user);
    $hotel = Hotel::factory()->create(['city' => 'Paris']);

    $this->patchJson("/api/hotels/{$hotel->id}", ['city' => 'Lyon'])
        ->assertOk()
        ->assertJsonPath('data.city', 'Lyon');
});

it('rejects update without a token', function () {
    $hotel = Hotel::factory()->create();

    $this->putJson("/api/hotels/{$hotel->id}", ['name' => 'Boom'])
        ->assertStatus(401);
});

it('validates rating range on update', function () {
    Sanctum::actingAs($this->user);
    $hotel = Hotel::factory()->create();

    $this->putJson("/api/hotels/{$hotel->id}", ['rating' => 9])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['rating']);
});

it('soft-deletes a hotel and cascades to its rooms', function () {
    Sanctum::actingAs($this->user);
    $hotel = Hotel::factory()->create();
    Room::factory()->count(2)->for($hotel)->create();

    $this->deleteJson("/api/hotels/{$hotel->id}")->assertNoContent();

    expect(Hotel::find($hotel->id))->toBeNull()
        ->and(Hotel::withTrashed()->find($hotel->id)->trashed())->toBeTrue();

    $stillSoft = Room::withTrashed()->where('hotel_id', $hotel->id)->get();
    expect($stillSoft->every->trashed())->toBeTrue();
});

it('rejects delete without a token', function () {
    $hotel = Hotel::factory()->create();
    $this->deleteJson("/api/hotels/{$hotel->id}")->assertStatus(401);
});

it('returns 404 for a soft-deleted hotel on update', function () {
    Sanctum::actingAs($this->user);
    $hotel = Hotel::factory()->create();
    $hotel->delete();

    // route model binding excludes soft-deleted by default
    $this->putJson("/api/hotels/{$hotel->id}", ['name' => 'Hi'])->assertNotFound();
});
