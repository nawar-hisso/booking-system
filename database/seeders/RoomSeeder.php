<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // each hotel gets 3-5 rooms with a mix of prices, occupancy and stock
        Hotel::all()->each(function (Hotel $hotel) {
            $count = random_int(3, 5);
            for ($i = 1; $i <= $count; $i++) {
                Room::factory()
                    ->for($hotel)
                    ->create();
            }

            // always leave one room as fully booked so the "skip if zero" check is testable
            Room::factory()->for($hotel)->create([
                'name' => 'Sold-out Room',
                'available_rooms' => 0,
            ]);

            // and one room that fits 1 guest only, to test the occupancy filter
            Room::factory()->for($hotel)->create([
                'name' => 'Single Room',
                'max_occupancy' => 1,
                'available_rooms' => 2,
            ]);
        });
    }
}
