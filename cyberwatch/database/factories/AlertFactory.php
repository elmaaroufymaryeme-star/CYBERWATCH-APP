<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AlertFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'severity' => fake()->randomElement(['low','medium','high','critical']),
            'description' => fake()->paragraph(),
            'source_ip' => fake()->ipv4(),
            'resolved' => fake()->boolean(20),
            'occurred_at' => fake()->dateTimeBetween('-30 days'),
        ];
    }
}