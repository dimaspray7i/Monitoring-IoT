<?php

namespace Database\Factories;

use App\Models\Relay;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RelayLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'relay_id'    => Relay::factory(),
            'user_id'     => User::factory(),
            'action'      => $this->faker->randomElement(['on', 'off']),
            'source'      => $this->faker->randomElement(['manual_dashboard', 'hardware_sync', 'automation']),
            'notes'       => $this->faker->sentence(),
            'action_time' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
