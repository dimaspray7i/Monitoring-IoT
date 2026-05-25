<?php

namespace Database\Factories;

use App\Models\Sensor;
use Illuminate\Database\Eloquent\Factories\Factory;

class SensorReadingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sensor_id'   => Sensor::factory(),
            'value'       => $this->faker->randomFloat(2, 20, 80),
            'unit'        => '°C',
            'recorded_at' => $this->faker->dateTimeBetween('-24 hours', 'now'),
        ];
    }

    /**
     * Create readings for a specific sensor with realistic values
     */
    public function forSensor(Sensor $sensor): static
    {
        $valueRange = match($sensor->sensor_type) {
            'temperature' => [18, 40],
            'humidity'    => [30, 90],
            'current'     => [0, 12],
            'voltage'     => [200, 245],
            'gas'         => [0, 500],
            'light'       => [0, 1200],
            default       => [0, 100],
        };

        return $this->state(fn (array $attributes) => [
            'sensor_id'   => $sensor->id,
            'value'       => $this->faker->randomFloat(2, $valueRange[0], $valueRange[1]),
            'unit'        => $sensor->unit,
            'recorded_at' => $this->faker->dateTimeBetween('-24 hours', 'now'),
        ]);
    }
}
