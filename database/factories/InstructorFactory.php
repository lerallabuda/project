<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InstructorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'bio' => fake()->paragraph(),
            'photo' => null,
            'specialization' => fake()->randomElement(['Hatha', 'Vinyasa', 'Yin', 'Ashtanga', 'Pilates']),
        ];
    }
}
