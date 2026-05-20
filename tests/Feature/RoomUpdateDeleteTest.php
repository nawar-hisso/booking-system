<?php

use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('updates a room via PUT when authenticated', function () {
    Sanctum::actingAs($this->user);
    $room = Room::factory()->for(Hotel::factory())->create([
        'price_per_night' => 100, 'max_occupancy' => 2, 'available_rooms' => 4,
    ]);

    $this->putJson("/api/rooms/{$room->id}", [
        'price_per_night' => 150,
        'available_rooms' => 0,
    ])
        ->assertOk()
        ->assertJsonPath('data.price_per_night', 150)
        ->assertJsonPath('data.available_rooms', 0);

    $this->assertDatabaseHas('rooms', ['id' => $room->id, 'available_rooms' => 0]);
});

it('rejects room update without a token', function () {
    $room = Room::factory()->for(Hotel::factory())->create();
    $this->putJson("/api/rooms/{$room->id}", ['price_per_night' => 200])->assertStatus(401);
});

it('soft-deletes a room', function () {
    Sanctum::actingAs($this->user);
    $room = Room::factory()->for(Hotel::factory())->create();

    $this->deleteJson("/api/rooms/{$room->id}")->assertNoContent();

    expect(Room::find($room->id))->toBeNull()
        ->and(Room::withTrashed()->find($room->id)->trashed())->toBeTrue();
});

it('rejects room delete without a token', function () {
    $room = Room::factory()->for(Hotel::factory())->create();
    $this->deleteJson("/api/rooms/{$room->id}")->assertStatus(401);
});

it('validates available_rooms bounds on update', function () {
    Sanctum::actingAs($this->user);
    $room = Room::factory()->for(Hotel::factory())->create();

    $this->putJson("/api/rooms/{$room->id}", ['available_rooms' => -1])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['available_rooms']);
});
