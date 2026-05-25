<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

class SensorFactory extends Factory
{
    public function definition(): array
    {
        $types = [
            ['type' => 'temperature', 'unit' => '°C', 'min' => 18.0,  'max' => 35.0,  'name' => 'Sensor Suhu'],
            ['type' => 'humidity',    'unit' => '%',  'min' => 30.0,  'max' => 80.0,  'name' => 'Sensor Kelembapan'],
            ['type' => 'current',     'unit' => 'A',  'min' => 0.0,   'max' => 10.0,  'name' => 'Sensor Arus'],
            ['type' => 'voltage',     'unit' => 'V',  'min' => 200.0, 'max' => 240.0, 'name' => 'Sensor Tegangan'],
            ['type' => 'gas',         'unit' => 'ppm','min' => 0.0,   'max' => 300.0, 'name' => 'Sensor Gas'],
            ['type' => 'light',       'unit' => 'lux','min' => 0.0,   'max' => 1000.0,'name' => 'Sensor Cahaya'],
        ];

        $selected = $this->faker->randomElement($types);

        return [
            'device_id'     => Device::factory(),
            'sensor_name'   => $selected['name'] . ' ' . $this->faker->numerify('##'),
            'sensor_type'   => $selected['type'],
            'unit'          => $selected['unit'],
            'pin_number'    => 'GPIO' . $this->faker->numberBetween(1, 36),
            'min_threshold' => $selected['min'],
            'max_threshold' => $selected['max'],
            'is_active'     => true,
        ];
    }

    public function temperature(): static
    {
        return $this->state(fn (array $attributes) => [
            'sensor_name'   => 'Sensor Suhu ' . fake()->numerify('##'),
            'sensor_type'   => 'temperature',
            'unit'          => '°C',
            'min_threshold' => 18.00,
            'max_threshold' => 35.00,
        ]);
    }

    public function humidity(): static
    {
        return $this->state(fn (array $attributes) => [
            'sensor_name'   => 'Sensor Kelembapan ' . fake()->numerify('##'),
            'sensor_type'   => 'humidity',
            'unit'          => '%',
            'min_threshold' => 30.00,
            'max_threshold' => 80.00,
        ]);
    }
}
