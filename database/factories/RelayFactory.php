<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

class RelayFactory extends Factory
{
    public function definition(): array
    {
        $relayNames = [
            'Lampu Utama', 'Kipas Exhaust', 'Pompa Air',
            'AC Server', 'Lampu Darurat', 'Motor Konveyor',
            'Heater', 'Valve Air', 'Alarm', 'Lampu Indikator'
        ];

        return [
            'device_id'   => Device::factory(),
            'relay_name'  => $this->faker->unique()->randomElement($relayNames),
            'pin_number'  => 'D' . $this->faker->numberBetween(1, 8),
            'status'      => $this->faker->randomElement(['on', 'off', 'off', 'off']),
            'description' => $this->faker->sentence(),
            'is_active'   => true,
        ];
    }

    public function on(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'on']);
    }

    public function off(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'off']);
    }
}
