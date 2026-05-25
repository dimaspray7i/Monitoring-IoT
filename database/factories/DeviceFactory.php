<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DeviceFactory extends Factory
{
    public function definition(): array
    {
        $types = ['esp32', 'arduino', 'raspberry', 'other'];
        $locations = [
            'Ruang Server Lt.1', 'Gudang Utama', 'Ruang Produksi A',
            'Ruang Produksi B', 'Kantor Utama', 'Ruang Panel Listrik',
            'Basement', 'Rooftop', 'Lab IoT', 'Ruang Meeting'
        ];

        return [
            'user_id'     => User::factory(),
            'device_name' => $this->faker->words(3, true) . ' Sensor',
            'device_code' => strtoupper('ESP32-' . $this->faker->unique()->numerify('###')),
            'location'    => $this->faker->randomElement($locations),
            'status'      => $this->faker->randomElement(['online', 'online', 'online', 'offline']),
            'device_type' => $this->faker->randomElement($types),
            'ip_address'  => $this->faker->localIpv4(),
            'api_token'   => Str::random(64),
            'last_seen'   => $this->faker->dateTimeBetween('-1 hour', 'now'),
        ];
    }

    public function online(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'    => 'online',
            'last_seen' => now()->subMinutes(rand(1, 30)),
        ]);
    }

    public function offline(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'    => 'offline',
            'last_seen' => now()->subHours(rand(1, 48)),
        ]);
    }
}
