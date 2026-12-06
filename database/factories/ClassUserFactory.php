<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\classes;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassUserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'class_id' => classes::factory(),

            'day_input' => fake()->dateTimeBetween('-1 month', 'now'),
            'day_output' => null,

            'reservation_date' => fake()->dateTimeBetween('now', '+1 month'),

            'status' => fake()->randomElement([
                'confirmed',
                'attended',
                'cancelled',
            ]),
        ];
    }
}