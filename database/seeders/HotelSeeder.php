<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        // a few hand-picked hotels spread across the five cities the factory uses
        $hotels = [
            ['Eiffel View Hotel',     'Paris',    'France',                5],
            ['Le Marais Boutique',    'Paris',    'France',                4],
            ['Thames Riverside',      'London',   'United Kingdom',        4],
            ['Kensington Grand',      'London',   'United Kingdom',        5],
            ['Times Square Inn',      'New York', 'United States',         3],
            ['Central Park Suites',   'New York', 'United States',         5],
            ['Shibuya Crossing Hotel','Tokyo',    'Japan',                 4],
            ['Asakusa Traditional',   'Tokyo',    'Japan',                 4],
            ['Marina Bay Towers',     'Dubai',    'United Arab Emirates',  5],
            ['Desert Palms Resort',   'Dubai',    'United Arab Emirates',  4],
        ];

        foreach ($hotels as [$name, $city, $country, $rating]) {
            Hotel::updateOrCreate(
                ['name' => $name],
                ['city' => $city, 'country' => $country, 'rating' => $rating],
            );
        }
    }
}
