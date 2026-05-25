<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Alert;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik dengan fallback aman (jika tabel kosong/error)
        try {
            $totalDevices = Device::count();
            $onlineDevices = Device::where('status', 'online')->count();
            $activeAlerts = Alert::where('is_resolved', false)->count();
        } catch (\Exception $e) {
            // Fallback jika query gagal (misal tabel belum ada)
            $totalDevices = 0;
            $onlineDevices = 0;
            $activeAlerts = 0;
        }
        
        // Dummy Data Sensor
        $sensors = collect([
            (object) ['id' => 1, 'name' => 'Suhu Ruang Server', 'value' => 32.5, 'unit' => '°C', 'type' => 'temperature', 'status' => 'normal'],
            (object) ['id' => 2, 'name' => 'Kelembapan Gudang', 'value' => 65.2, 'unit' => '%', 'type' => 'humidity', 'status' => 'warning'],
            (object) ['id' => 3, 'name' => 'Arus Listrik Panel A', 'value' => 4.8, 'unit' => 'A', 'type' => 'current', 'status' => 'normal'],
            (object) ['id' => 4, 'name' => 'Tegangan Motor Induk', 'value' => 220.1, 'unit' => 'V', 'type' => 'voltage', 'status' => 'normal'],
        ]);

        // Dummy Activity Log
        $recentActivities = collect([
            ['time' => '13:05', 'user' => 'Admin', 'activity' => 'Login System', 'type' => 'login'],
            ['time' => '12:48', 'user' => 'System', 'activity' => 'Alert: Suhu Tinggi', 'type' => 'alert'],
            ['time' => '12:30', 'user' => 'Admin', 'activity' => 'Relay Lampu ON', 'type' => 'relay'],
        ]);

        return view('dashboard', compact(
            'totalDevices', 
            'onlineDevices', 
            'activeAlerts', 
            'sensors', 
            'recentActivities'
        ));
    }
}