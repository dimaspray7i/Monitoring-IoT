<?php

namespace Database\Factories;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlertFactory extends Factory
{
    public function definition(): array
    {
        $levels   = ['low', 'medium', 'high', 'critical'];
        $messages = [
            'Suhu ruangan melebihi batas normal (%s°C)',
            'Kelembapan terlalu tinggi (%s%%)',
            'Arus listrik tidak stabil (%s A)',
            'Tegangan drop di bawah normal (%s V)',
            'Konsentrasi gas berbahaya terdeteksi (%s ppm)',
            'Sensor tidak merespons selama 5 menit',
            'Nilai sensor melebihi ambang batas maksimum',
        ];

        $level     = $this->faker->randomElement($levels);
        $isResolved = $this->faker->boolean(30);

        return [
            'sensor_id'   => Sensor::factory(),
            'message'     => sprintf(
                $this->faker->randomElement($messages),
                $this->faker->randomFloat(1, 30, 80)
            ),
            'alert_level' => $level,
            'is_read'     => $this->faker->boolean(50),
            'is_resolved' => $isResolved,
            'resolved_at' => $isResolved ? $this->faker->dateTimeBetween('-1 week', 'now') : null,
            'resolved_by' => $isResolved ? null : null, // will be set in seeder
        ];
    }

    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'alert_level' => 'critical',
            'is_read'     => false,
            'is_resolved' => false,
        ]);
    }

    public function unread(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read'     => false,
            'is_resolved' => false,
        ]);
    }
}
