<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Sensor;
use App\Models\SensorReading;
use App\Models\User;

class ChartApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_chart_api_returns_expected_structure()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $sensor = Sensor::factory()->create();
        SensorReading::factory()->count(10)->forSensor($sensor)->create();

        $response = $this->getJson("/api/chart-data/{$sensor->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'labels',
                'datasets' => [
                    ['data', 'label']
                ]
            ]);
    }
}
