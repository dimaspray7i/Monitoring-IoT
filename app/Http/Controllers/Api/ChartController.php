<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SensorReading;
use App\Models\Sensor;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    /**
     * GET /api/chart-data/{sensor_id}
     * Return real-time sensor data for Chart.js
     */
    public function getData($sensor_id)
    {
        // Get last 288 readings (24 hours of 5-minute intervals)
        $readings = SensorReading::where('sensor_id', $sensor_id)
            ->orderBy('recorded_at', 'asc')
            ->limit(288)
            ->get();

        if ($readings->isEmpty()) {
            return response()->json([
                'labels' => [],
                'datasets' => [
                    [
                        'label' => 'No Data',
                        'data' => [],
                        'borderColor' => 'rgb(255, 99, 132)',
                        'backgroundColor' => 'rgba(255, 99, 132, 0.1)',
                    ]
                ]
            ]);
        }

        // Format data for Chart.js
        $labels = $readings->map(function ($reading) {
            return $reading->recorded_at->format('H:i');
        })->toArray();

        $data = $readings->map(function ($reading) {
            return (float) $reading->value;
        })->toArray();

        // Get sensor for color coding
        $sensor = Sensor::find($sensor_id);
        $color = $this->getSensorColor($sensor?->sensor_type ?? 'temperature');

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => $sensor?->sensor_name ?? 'Sensor Data',
                    'data' => $data,
                    'borderColor' => $color['border'],
                    'backgroundColor' => $color['bg'],
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.4,
                    'pointRadius' => 3,
                    'pointBackgroundColor' => $color['border'],
                    'pointBorderColor' => '#fff',
                    'pointBorderWidth' => 1,
                ]
            ]
        ]);
    }

    /**
     * Get multiple sensor data at once
     * GET /api/chart-data?sensors=1,2,3
     */
    public function getMultiple(Request $request)
    {
        $sensorIds = explode(',', $request->query('sensors', ''));
        $sensorIds = array_filter($sensorIds, function($id) {
            return is_numeric($id) && (int)$id > 0;
        });

        if (empty($sensorIds)) {
            return response()->json(['error' => 'No sensors specified'], 400);
        }

        $datasets = [];

        foreach ($sensorIds as $sensorId) {
            $readings = SensorReading::where('sensor_id', $sensorId)
                ->orderBy('recorded_at', 'asc')
                ->limit(288)
                ->get();

            if ($readings->isEmpty()) continue;

            $sensor = Sensor::find($sensorId);
            $color = $this->getSensorColor($sensor?->sensor_type ?? 'temperature');

            $datasets[] = [
                'label' => $sensor?->sensor_name ?? "Sensor {$sensorId}",
                'data' => $readings->map(fn($r) => (float) $r->value)->toArray(),
                'borderColor' => $color['border'],
                'backgroundColor' => $color['bg'],
                'borderWidth' => 2,
                'fill' => true,
                'tension' => 0.4,
                'pointRadius' => 2,
            ];
        }

        // Get labels from first sensor
        $firstReading = SensorReading::where('sensor_id', reset($sensorIds))
            ->orderBy('recorded_at', 'asc')
            ->limit(288)
            ->get();

        $labels = $firstReading->map(fn($r) => $r->recorded_at->format('H:i'))->toArray();

        return response()->json([
            'labels' => $labels,
            'datasets' => $datasets
        ]);
    }

    /**
     * Get sensor statistics
     * GET /api/sensor-stats/{sensor_id}
     */
    public function getStats($sensor_id)
    {
        $readings = SensorReading::where('sensor_id', $sensor_id)
            ->orderBy('recorded_at', 'desc')
            ->limit(288)
            ->get();

        if ($readings->isEmpty()) {
            return response()->json(['error' => 'No data found'], 404);
        }

        $values = $readings->pluck('value')->toArray();

        return response()->json([
            'current' => $values[0] ?? 0,
            'min' => min($values),
            'max' => max($values),
            'average' => round(array_sum($values) / count($values), 2),
            'count' => count($values),
        ]);
    }

    private function getSensorColor($type)
    {
        $colors = [
            'temperature' => [
                'border' => 'rgba(255, 107, 107, 1)',
                'bg' => 'rgba(255, 107, 107, 0.1)',
            ],
            'humidity' => [
                'border' => 'rgba(66, 165, 245, 1)',
                'bg' => 'rgba(66, 165, 245, 0.1)',
            ],
            'current' => [
                'border' => 'rgba(255, 193, 7, 1)',
                'bg' => 'rgba(255, 193, 7, 0.1)',
            ],
            'voltage' => [
                'border' => 'rgba(129, 199, 132, 1)',
                'bg' => 'rgba(129, 199, 132, 0.1)',
            ],
            'gas' => [
                'border' => 'rgba(244, 67, 54, 1)',
                'bg' => 'rgba(244, 67, 54, 0.1)',
            ],
            'pressure' => [
                'border' => 'rgba(156, 39, 176, 1)',
                'bg' => 'rgba(156, 39, 176, 0.1)',
            ],
            'light' => [
                'border' => 'rgba(255, 235, 59, 1)',
                'bg' => 'rgba(255, 235, 59, 0.1)',
            ],
            'motion' => [
                'border' => 'rgba(103, 58, 183, 1)',
                'bg' => 'rgba(103, 58, 183, 0.1)',
            ],
        ];

        return $colors[$type] ?? [
            'border' => 'rgba(158, 158, 158, 1)',
            'bg' => 'rgba(158, 158, 158, 0.1)',
        ];
    }
}
