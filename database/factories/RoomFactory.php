<?php

namespace Database\Factories;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        $types = ['Standard Room', 'Deluxe Room', 'Suite', 'Family Room', 'King Room'];

        return [
            'hotel_id' => Hotel::factory(),
            'name' => $this->faker->randomElement($types),
            'price_per_night' => $this->faker->randomFloat(2, 60, 400),
            'max_occupancy' => $this->faker->numberBetween(1, 4),
            'available_rooms' => $this->faker->numberBetween(0, 10),
        ];
    }
}
