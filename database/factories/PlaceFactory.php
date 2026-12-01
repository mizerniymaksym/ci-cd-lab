<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Place>
 */
class PlaceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->company(),
            'address' => fake()->streetAddress(),
            'latitude' => fake()->latitude(48.88, 48.95),
            'longitude' => fake()->longitude(24.66, 24.76),
            'description' => fake()->sentence(),
            'is_verified' => fake()->boolean(70),
        ];
    }
}
