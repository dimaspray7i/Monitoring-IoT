<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Alert;
use App\Models\Sensor;
use App\Models\SensorReading;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // ===== STATISTICS =====
        $totalDevices = Device::where('user_id', $userId)->count();
        $onlineDevices = Device::where('user_id', $userId)->where('status', 'online')->count();
        $activeAlerts = Alert::whereHas('sensor.device', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('is_resolved', false)->count();

        // ===== REAL SENSOR DATA =====
        // Get latest reading from each active sensor
        $sensors = Sensor::whereHas('device', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('is_active', true)
        ->with('latestReading', 'device')
        ->limit(8)
        ->get()
        ->map(function($sensor) {
            $reading = $sensor->latestReading;
            return (object) [
                'id' => $sensor->id,
                'name' => $sensor->sensor_name,
                'value' => $reading?->value ?? 0,
                'unit' => $reading?->unit ?? $sensor->unit,
                'type' => $sensor->sensor_type,
                'status' => $sensor->getStatus(),
                'device_name' => $sensor->device->device_name,
            ];
        });

        // ===== RECENT ACTIVITIES =====
        $recentActivities = ActivityLog::whereHas('user.devices', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->orWhere('user_id', $userId)
        ->latest('activity_time')
        ->limit(6)
        ->get()
        ->map(function($log) {
            return [
                'time' => $log->activity_time->format('H:i'),
                'user' => $log->user->name,
                'activity' => $log->description,
                'type' => $log->activity,
                'icon' => $log->activityIcon(),
                'color' => $log->activityColor(),
            ];
        });

        // ===== RECENT ALERTS =====
        $recentAlerts = Alert::whereHas('sensor.device', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->latest()
        ->limit(5)
        ->get()
        ->map(function($alert) {
            return [
                'id' => $alert->id,
                'message' => $alert->message,
                'level' => $alert->alert_level,
                'badge_class' => $alert->severityBadgeClass(),
                'is_read' => $alert->is_read,
                'is_resolved' => $alert->is_resolved,
                'sensor_name' => $alert->sensor->sensor_name,
            ];
        });

        // ===== DEVICE STATUS CHART =====
        $deviceStatuses = Device::where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // ===== POWER USAGE (from current sensor if exists) =====
        $powerUsage = SensorReading::whereHas('sensor.device', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->whereHas('sensor', function($q) {
            $q->where('sensor_type', 'current');
        })
        ->latest('recorded_at')
        ->first()
        ?->value ?? 0;

        return view('dashboard', compact(
            'totalDevices',
            'onlineDevices',
            'activeAlerts',
            'sensors',
            'recentActivities',
            'recentAlerts',
            'deviceStatuses',
            'powerUsage'
        ));
    }
}