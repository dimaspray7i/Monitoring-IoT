<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Sensor;
use App\Models\User;

class SensorCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_shows_sensors()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $device = \App\Models\Device::factory()->create(['user_id' => $user->id]);
        $sensors = Sensor::factory()->count(3)->create(['device_id' => $device->id]);

        $response = $this->get(route('sensors.index'));

        $response->assertStatus(200);

        foreach ($sensors as $sensor) {
            $response->assertSeeText($sensor->sensor_name);
        }
    }
}
