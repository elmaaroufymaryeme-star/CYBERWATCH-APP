<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word() . '-service',
            'status' => fake()->randomElement(['up','down','degraded']),
            'last_check' => fake()->dateTimeThisMonth(),
        ];
    }
}