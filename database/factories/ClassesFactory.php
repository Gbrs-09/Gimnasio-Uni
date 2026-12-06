<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\classes;

class ClassesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Danza',
                'Spinning',
                'Pilates',
                'Yoga',
                'CrossFit',
                'Zumba',
                'Funcional',
            ]),

            'description' => fake()->sentence(10),

            'duration_minutes' => fake()->randomElement([
                45,
                60,
                90,
            ]),

            'capacity' => fake()->numberBetween(10, 30),

            'intensity' => fake()->randomElement([
                'Bajo',
                'Medio',
                'Alto',
            ]),

            'is_active' => fake()->boolean(90),
        ];
    }
}