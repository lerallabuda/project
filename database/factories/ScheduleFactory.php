<?php

namespace Database\Factories;

use App\Models\YogaClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_id' => YogaClass::factory(),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+30 days'),
            'capacity' => fake()->numberBetween(8, 20),
        ];
    }
}
