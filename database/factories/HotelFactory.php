<?php

namespace Database\Factories;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hotel>
 */
class HotelFactory extends Factory
{
    protected $model = Hotel::class;

    public function definition(): array
    {
        $cities = [
            ['Paris', 'France'],
            ['London', 'United Kingdom'],
            ['New York', 'United States'],
            ['Tokyo', 'Japan'],
            ['Dubai', 'United Arab Emirates'],
        ];
        [$city, $country] = $this->faker->randomElement($cities);

        return [
            'name' => $this->faker->company().' Hotel',
            'city' => $city,
            'country' => $country,
            'rating' => $this->faker->numberBetween(3, 5),
        ];
    }
}
