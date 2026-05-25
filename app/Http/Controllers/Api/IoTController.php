<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Sensor;
use App\Models\SensorReading;
use App\Models\Relay;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class IoTController extends Controller
{
    /**
     * Endpoint: POST /api/sensor-data
     * Digunakan oleh ESP32 untuk mengirim data sensor
     */
    public function storeSensorData(Request $request)
    {
        // Validasi Input JSON dari ESP32
        $validated = $request->validate([
            'device_code' => 'required|string|exists:devices,device_code',
            'sensor_name' => 'required|string', // misal: 'temp_01'
            'value'       => 'required|numeric',
            'unit'        => 'nullable|string',
        ]);

        // 1. Cari Device berdasarkan Kode Unik
        $device = Device::where('device_code', $validated['device_code'])->first();
        
        if (!$device) {
            return response()->json(['error' => 'Device not found'], 404);
        }

        // Update Status Device ke Online & Last Seen
        $device->update([
            'status' => 'online',
            'last_seen' => now()
        ]);

        // 2. Cari atau Buat Sensor
        $sensor = Sensor::firstOrCreate(
            [
                'device_id' => $device->id,
                'sensor_name' => $validated['sensor_name']
            ],
            [
                'sensor_type' => 'temperature', // Default, bisa disesuaikan logic mapping
                'unit' => $validated['unit'] ?? 'C',
                'is_active' => true
            ]
        );

        // 3. Simpan Data Reading
        $reading = SensorReading::create([
            'sensor_id' => $sensor->id,
            'value' => $validated['value'],
            'unit' => $validated['unit'] ?? $sensor->unit,
            'recorded_at' => now()
        ]);

        // 4. Cek Threshold & Buat Alert (Opsional)
        // Jika nilai melebihi batas max_threshold yang diset di database sensor
        if ($sensor->max_threshold && $validated['value'] > $sensor->max_threshold) {
            Alert::create([
                'sensor_id' => $sensor->id,
                'message' => "Nilai {$sensor->sensor_name} terlalu tinggi: {$validated['value']} {$sensor->unit}",
                'alert_level' => 'high',
                'is_read' => false
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data received successfully',
            'reading_id' => $reading->id
        ], 201);
    }

    /**
     * Endpoint: GET /api/relay-status/{device_code}/{relay_name}
     * Digunakan oleh ESP32 untuk mengecek status relay sebelum menyalakan/mematikan
     * Atau bisa juga digunakan untuk sinkronisasi status
     */
    public function getRelayStatus($deviceCode, $relayName)
    {
        $device = Device::where('device_code', $deviceCode)->first();
        if (!$device) return response()->json(['error' => 'Device not found'], 404);

        $relay = Relay::where('device_id', $device->id)
                      ->where('relay_name', $relayName)
                      ->first();

        if (!$relay) {
            // Jika relay belum ada di DB, buat default OFF
            $relay = Relay::create([
                'device_id' => $device->id,
                'relay_name' => $relayName,
                'status' => 'off',
                'is_active' => true
            ]);
        }

        return response()->json([
            'relay_name' => $relay->relay_name,
            'status' => $relay->status, // 'on' or 'off'
            'pin_number' => $relay->pin_number
        ]);
    }

    /**
     * Endpoint: POST /api/relay-control
     * Digunakan jika ESP32 ingin melaporkan bahwa ia telah mengubah status relay
     * (Sinkronisasi status dari Hardware ke Web)
     */
    public function updateRelayFromHardware(Request $request)
    {
        $validated = $request->validate([
            'device_code' => 'required|string|exists:devices,device_code',
            'relay_name' => 'required|string',
            'status' => 'required|in:on,off'
        ]);

        $device = Device::where('device_code', $validated['device_code'])->first();
        $relay = Relay::where('device_id', $device->id)
                      ->where('relay_name', $validated['relay_name'])
                      ->first();

        if ($relay) {
            $relay->update(['status' => $validated['status']]);
            
            // Log aktivitas otomatis
            \App\Models\RelayLog::create([
                'relay_id' => $relay->id,
                'user_id' => null, // Null karena berasal dari hardware/API
                'action' => $validated['status'],
                'source' => 'hardware_sync',
                'notes' => 'Status updated from ESP32'
            ]);

            return response()->json(['success' => true, 'new_status' => $validated['status']]);
        }

        return response()->json(['error' => 'Relay not found'], 404);
    }
}