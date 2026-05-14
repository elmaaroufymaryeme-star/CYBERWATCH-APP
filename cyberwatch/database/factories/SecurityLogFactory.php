<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SecurityLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_type' => fake()->randomElement(['login_failure', 'file_change', 'unauthorized_access']),
            'details' => fake()->sentence(),
            'ip_address' => fake()->ipv4(),
        ];
    }
}