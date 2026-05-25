<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Alert;
use App\Models\Device;
use App\Models\Relay;
use App\Models\RelayLog;
use App\Models\Sensor;
use App\Models\SensorReading;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. CREATE USERS (Admin, Operator, Viewer)
        // ============================================================
        $admin = User::create([
            'name'              => 'Administrator',
            'email'             => 'admin@iot.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'api_token'         => Str::random(64),
        ]);

        $operator = User::create([
            'name'              => 'Operator Sistem',
            'email'             => 'operator@iot.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'role'              => 'operator',
            'api_token'         => Str::random(64),
        ]);

        $viewer = User::create([
            'name'              => 'Viewer Monitor',
            'email'             => 'viewer@iot.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'role'              => 'viewer',
            'api_token'         => Str::random(64),
        ]);

        // ============================================================
        // 2. CREATE DEVICES (milik admin)
        // ============================================================
        $device1 = Device::create([
            'user_id'     => $admin->id,
            'device_name' => 'ESP32 Ruang Server',
            'device_code' => 'ESP32-001',
            'location'    => 'Ruang Server Lt.1',
            'status'      => 'online',
            'device_type' => 'esp32',
            'ip_address'  => '192.168.1.101',
            'api_token'   => Str::random(64),
            'last_seen'   => now()->subMinutes(2),
        ]);

        $device2 = Device::create([
            'user_id'     => $admin->id,
            'device_name' => 'ESP32 Gudang Utama',
            'device_code' => 'ESP32-002',
            'location'    => 'Gudang Lantai 1',
            'status'      => 'online',
            'device_type' => 'esp32',
            'ip_address'  => '192.168.1.102',
            'api_token'   => Str::random(64),
            'last_seen'   => now()->subMinutes(5),
        ]);

        $device3 = Device::create([
            'user_id'     => $admin->id,
            'device_name' => 'Arduino Ruang Produksi',
            'device_code' => 'ARD-001',
            'location'    => 'Ruang Produksi A',
            'status'      => 'offline',
            'device_type' => 'arduino',
            'ip_address'  => '192.168.1.103',
            'api_token'   => Str::random(64),
            'last_seen'   => now()->subHours(3),
        ]);

        // ============================================================
        // 3. CREATE SENSORS per device
        // ============================================================

        // Device 1 sensors
        $sensor1 = Sensor::create([
            'device_id'     => $device1->id,
            'sensor_name'   => 'Suhu Server Room',
            'sensor_type'   => 'temperature',
            'unit'          => '°C',
            'pin_number'    => 'GPIO4',
            'min_threshold' => 18.00,
            'max_threshold' => 30.00,
            'is_active'     => true,
        ]);

        $sensor2 = Sensor::create([
            'device_id'     => $device1->id,
            'sensor_name'   => 'Kelembapan Server Room',
            'sensor_type'   => 'humidity',
            'unit'          => '%',
            'pin_number'    => 'GPIO5',
            'min_threshold' => 40.00,
            'max_threshold' => 70.00,
            'is_active'     => true,
        ]);

        $sensor3 = Sensor::create([
            'device_id'     => $device1->id,
            'sensor_name'   => 'Arus Panel Utama',
            'sensor_type'   => 'current',
            'unit'          => 'A',
            'pin_number'    => 'GPIO34',
            'min_threshold' => 0.00,
            'max_threshold' => 8.00,
            'is_active'     => true,
        ]);

        // Device 2 sensors
        $sensor4 = Sensor::create([
            'device_id'     => $device2->id,
            'sensor_name'   => 'Suhu Gudang',
            'sensor_type'   => 'temperature',
            'unit'          => '°C',
            'pin_number'    => 'GPIO4',
            'min_threshold' => 15.00,
            'max_threshold' => 35.00,
            'is_active'     => true,
        ]);

        $sensor5 = Sensor::create([
            'device_id'     => $device2->id,
            'sensor_name'   => 'Kelembapan Gudang',
            'sensor_type'   => 'humidity',
            'unit'          => '%',
            'pin_number'    => 'GPIO5',
            'min_threshold' => 30.00,
            'max_threshold' => 80.00,
            'is_active'     => true,
        ]);

        $sensor6 = Sensor::create([
            'device_id'     => $device2->id,
            'sensor_name'   => 'Gas CO Gudang',
            'sensor_type'   => 'gas',
            'unit'          => 'ppm',
            'pin_number'    => 'GPIO35',
            'min_threshold' => 0.00,
            'max_threshold' => 50.00,
            'is_active'     => true,
        ]);

        // Device 3 sensors
        $sensor7 = Sensor::create([
            'device_id'     => $device3->id,
            'sensor_name'   => 'Tegangan Motor',
            'sensor_type'   => 'voltage',
            'unit'          => 'V',
            'pin_number'    => 'A0',
            'min_threshold' => 210.00,
            'max_threshold' => 240.00,
            'is_active'     => true,
        ]);

        $sensors = collect([$sensor1, $sensor2, $sensor3, $sensor4, $sensor5, $sensor6, $sensor7]);

        // ============================================================
        // 4. CREATE SENSOR READINGS (24 jam historis)
        // ============================================================
        $sensorData = [
            $sensor1->id => ['min' => 22, 'max' => 35, 'unit' => '°C'],
            $sensor2->id => ['min' => 45, 'max' => 75, 'unit' => '%'],
            $sensor3->id => ['min' => 2,  'max' => 9,  'unit' => 'A'],
            $sensor4->id => ['min' => 20, 'max' => 38, 'unit' => '°C'],
            $sensor5->id => ['min' => 40, 'max' => 85, 'unit' => '%'],
            $sensor6->id => ['min' => 5,  'max' => 60, 'unit' => 'ppm'],
            $sensor7->id => ['min' => 208,'max' => 238,'unit' => 'V'],
        ];

        foreach ($sensorData as $sensorId => $range) {
            $readings = [];
            // Generate data tiap 5 menit selama 24 jam = 288 data points
            for ($i = 288; $i >= 0; $i--) {
                $readings[] = [
                    'sensor_id'   => $sensorId,
                    'value'       => round(fake()->randomFloat(2, $range['min'], $range['max']), 2),
                    'unit'        => $range['unit'],
                    'recorded_at' => now()->subMinutes($i * 5)->toDateTimeString(),
                    'created_at'  => now()->subMinutes($i * 5)->toDateTimeString(),
                    'updated_at'  => now()->subMinutes($i * 5)->toDateTimeString(),
                ];
            }
            // Bulk insert for performance
            SensorReading::insert($readings);
        }

        // ============================================================
        // 5. CREATE RELAYS
        // ============================================================
        $relay1 = Relay::create([
            'device_id'   => $device1->id,
            'relay_name'  => 'Lampu Server Room',
            'pin_number'  => 'D1',
            'status'      => 'on',
            'description' => 'Kontrol lampu utama ruang server',
            'is_active'   => true,
        ]);

        $relay2 = Relay::create([
            'device_id'   => $device1->id,
            'relay_name'  => 'AC Server',
            'pin_number'  => 'D2',
            'status'      => 'on',
            'description' => 'Kontrol AC ruang server',
            'is_active'   => true,
        ]);

        $relay3 = Relay::create([
            'device_id'   => $device2->id,
            'relay_name'  => 'Kipas Exhaust Gudang',
            'pin_number'  => 'D1',
            'status'      => 'off',
            'description' => 'Kipas ventilasi gudang',
            'is_active'   => true,
        ]);

        $relay4 = Relay::create([
            'device_id'   => $device2->id,
            'relay_name'  => 'Pompa Air Gudang',
            'pin_number'  => 'D2',
            'status'      => 'off',
            'description' => 'Pompa air otomatis',
            'is_active'   => true,
        ]);

        $relay5 = Relay::create([
            'device_id'   => $device3->id,
            'relay_name'  => 'Motor Konveyor A',
            'pin_number'  => 'D3',
            'status'      => 'off',
            'description' => 'Motor produksi line A',
            'is_active'   => false, // device offline
        ]);

        // Relay Logs
        $relays = [$relay1, $relay2, $relay3, $relay4, $relay5];
        foreach ($relays as $relay) {
            for ($i = 0; $i < 5; $i++) {
                RelayLog::create([
                    'relay_id'    => $relay->id,
                    'user_id'     => fake()->randomElement([$admin->id, $operator->id]),
                    'action'      => fake()->randomElement(['on', 'off']),
                    'source'      => fake()->randomElement(['manual_dashboard', 'hardware_sync']),
                    'notes'       => fake()->sentence(),
                    'action_time' => now()->subHours(fake()->numberBetween(1, 48)),
                ]);
            }
        }

        // ============================================================
        // 6. CREATE ALERTS
        // ============================================================
        $alertData = [
            ['sensor' => $sensor1, 'msg' => 'Suhu Server Room sangat tinggi: 36.5°C (Max: 30°C)', 'level' => 'critical', 'read' => false, 'resolved' => false],
            ['sensor' => $sensor2, 'msg' => 'Kelembapan Server Room tinggi: 78% (Max: 70%)',       'level' => 'high',     'read' => false, 'resolved' => false],
            ['sensor' => $sensor5, 'msg' => 'Kelembapan Gudang melebihi batas: 88%',               'level' => 'high',     'read' => true,  'resolved' => false],
            ['sensor' => $sensor6, 'msg' => 'Terdeteksi gas CO di gudang: 65 ppm (Max: 50 ppm)',   'level' => 'critical', 'read' => false, 'resolved' => false],
            ['sensor' => $sensor1, 'msg' => 'Suhu naik cepat dalam 10 menit terakhir',             'level' => 'medium',   'read' => true,  'resolved' => true],
            ['sensor' => $sensor3, 'msg' => 'Arus listrik mendekati batas maksimum: 7.8 A',        'level' => 'medium',   'read' => true,  'resolved' => true],
            ['sensor' => $sensor7, 'msg' => 'Tegangan motor tidak stabil: 205V',                   'level' => 'low',      'read' => true,  'resolved' => true],
            ['sensor' => $sensor4, 'msg' => 'Sensor suhu gudang menunjukkan anomali',               'level' => 'low',      'read' => false, 'resolved' => false],
        ];

        foreach ($alertData as $data) {
            Alert::create([
                'sensor_id'   => $data['sensor']->id,
                'message'     => $data['msg'],
                'alert_level' => $data['level'],
                'is_read'     => $data['read'],
                'is_resolved' => $data['resolved'],
                'resolved_at' => $data['resolved'] ? now()->subHours(rand(1, 24)) : null,
                'resolved_by' => $data['resolved'] ? $admin->id : null,
            ]);
        }

        // ============================================================
        // 7. CREATE ACTIVITY LOGS
        // ============================================================
        $logData = [
            ['user' => $admin,    'activity' => 'login',         'desc' => 'Admin berhasil login ke sistem', 'hours' => 1],
            ['user' => $admin,    'activity' => 'add_device',    'desc' => 'Menambahkan device ESP32-001',    'hours' => 2],
            ['user' => $admin,    'activity' => 'add_sensor',    'desc' => 'Menambahkan sensor suhu ke ESP32-001', 'hours' => 2],
            ['user' => $operator, 'activity' => 'login',         'desc' => 'Operator berhasil login',         'hours' => 3],
            ['user' => $operator, 'activity' => 'control_relay', 'desc' => 'Toggle Lampu Server Room menjadi ON', 'hours' => 3],
            ['user' => $admin,    'activity' => 'resolve_alert', 'desc' => 'Menyelesaikan alert suhu tinggi', 'hours' => 5],
            ['user' => $operator, 'activity' => 'control_relay', 'desc' => 'Toggle AC Server menjadi ON',     'hours' => 6],
            ['user' => $admin,    'activity' => 'update_device', 'desc' => 'Update lokasi device ESP32-002',  'hours' => 8],
            ['user' => $viewer,   'activity' => 'login',         'desc' => 'Viewer login untuk monitoring',   'hours' => 10],
            ['user' => $operator, 'activity' => 'logout',        'desc' => 'Operator logout dari sistem',     'hours' => 12],
            ['user' => $admin,    'activity' => 'login',         'desc' => 'Admin login - sesi baru',         'hours' => 24],
            ['user' => $admin,    'activity' => 'add_device',    'desc' => 'Menambahkan device ARD-001',      'hours' => 25],
        ];

        foreach ($logData as $data) {
            ActivityLog::create([
                'user_id'       => $data['user']->id,
                'activity'      => $data['activity'],
                'description'   => $data['desc'],
                'ip_address'    => '192.168.1.' . rand(10, 50),
                'user_agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'metadata'      => json_encode(['session' => Str::random(16)]),
                'activity_time' => now()->subHours($data['hours']),
                'created_at'    => now()->subHours($data['hours']),
                'updated_at'    => now()->subHours($data['hours']),
            ]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('👤 Admin:    admin@iot.com    / password');
        $this->command->info('👤 Operator: operator@iot.com / password');
        $this->command->info('👤 Viewer:   viewer@iot.com   / password');
        $this->command->info('📊 Created: 3 devices, 7 sensors, 2.000+ readings, 5 relays, 8 alerts');
    }
}
