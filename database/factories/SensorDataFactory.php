<?php

namespace Database\Factories;

use App\Models\SensorData;
use Illuminate\Database\Eloquent\Factories\Factory;

class SensorDataFactory extends Factory
{
    protected $model = SensorData::class;

    public function definition(): array
    {
        return [
            'ph' => fake()->randomFloat(2, 5.5, 6.5),
            'tds' => fake()->randomFloat(2, 500, 1000),
            'temperature' => fake()->randomFloat(2, 24, 30),
            'water_level' => fake()->randomFloat(2, 40, 100),
            'created_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
