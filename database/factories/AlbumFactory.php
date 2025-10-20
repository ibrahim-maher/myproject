<?php

namespace Database\Factories;

use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlbumFactory extends Factory
{
    protected $model = Album::class;

    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'image' => 'albums/default.jpg',
            'type' => fake()->numberBetween(1, 3),
            'release_year' => fake()->year(),
            'is_active' => fake()->boolean(80),
        ];
    }
}
