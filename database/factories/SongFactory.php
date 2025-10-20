<?php

namespace Database\Factories;

use App\Models\Song;
use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;

class SongFactory extends Factory
{
    protected $model = Song::class;

    public function definition(): array
    {
        return [
            'album_id' => Album::factory(),
            'title' => fake()->sentence(4),
            'lyrics' => fake()->paragraphs(3, true),
            'audio_file' => 'songs/sample.mp3',
            'download_file' => 'songs/download.mp3',
            'duration' => fake()->numberBetween(120, 300),
            'track_number' => fake()->numberBetween(1, 15),
            'type' => fake()->numberBetween(1, 3),
        ];
    }
}
