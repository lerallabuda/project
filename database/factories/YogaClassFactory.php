<?php

namespace Database\Factories;

use App\Models\Instructor;
use App\Models\YogaClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class YogaClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'instructor_id' => Instructor::factory(),
            'title' => fake()->unique()->words(2, true) . ' Yoga',
            'description' => fake()->paragraph(),
            'level' => fake()->randomElement(YogaClass::LEVELS),
            'duration' => fake()->randomElement([45, 60, 75, 90]),
            'price' => fake()->randomFloat(2, 10, 40),
            'image' => null,
        ];
    }
}