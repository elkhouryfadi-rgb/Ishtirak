<?php

namespace Database\Factories;

use App\Models\ReadingRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReadingRoute>
 */
class ReadingRouteFactory extends Factory
{
    protected $model = ReadingRoute::class;

    public function definition(): array
    {
        return [
            'name' => 'Route ' . fake()->unique()->bothify('??-##'),
            'reader_id' => null,
        ];
    }
}
