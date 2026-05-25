<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SensorController extends Controller
{
    /**
     * Display list of sensors
     */
    public function index(Request $request)
    {
        $query = Sensor::whereHas('device.user', function($q) {
            $q->where('id', Auth::id());
        });

        // Filter by device
        if ($request->has('device_id') && $request->device_id) {
            $query->where('device_id', $request->device_id);
        }

        // Filter by sensor type
        if ($request->has('type') && $request->type) {
            $query->where('sensor_type', $request->type);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('sensor_name', 'like', '%' . $request->search . '%');
        }

        $sensors = $query->with('device')->latest()->paginate(15);
        $devices = Device::where('user_id', Auth::id())->get();

        return view('sensors.index', compact('sensors', 'devices'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $devices = Device::where('user_id', Auth::id())->get();
        
        if ($devices->isEmpty()) {
            return redirect()->route('devices.index')
                ->with('error', 'Tambahkan device terlebih dahulu.');
        }

        $sensorTypes = [
            'temperature' => 'Temperature',
            'humidity' => 'Humidity',
            'current' => 'Current',
            'voltage' => 'Voltage',
            'gas' => 'Gas',
            'pressure' => 'Pressure',
            'light' => 'Light',
            'motion' => 'Motion',
        ];

        return view('sensors.create', compact('devices', 'sensorTypes'));
    }

    /**
     * Store sensor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'sensor_name' => 'required|string|max:100',
            'sensor_type' => 'required|string|in:temperature,humidity,current,voltage,gas,pressure,light,motion',
            'unit' => 'required|string|max:20',
            'pin_number' => 'required|string|max:20',
            'min_threshold' => 'nullable|numeric',
            'max_threshold' => 'nullable|numeric',
        ]);

        // Check device ownership
        $device = Device::findOrFail($validated['device_id']);
        if ($device->user_id !== Auth::id()) {
            abort(403);
        }

        $sensor = Sensor::create($validated);

        ActivityLog::log('add_sensor', "Menambahkan sensor {$sensor->sensor_name}", [
            'sensor_id' => $sensor->id,
            'device_id' => $device->id,
        ]);

        return redirect()->route('sensors.index')
            ->with('success', "Sensor '{$sensor->sensor_name}' berhasil ditambahkan.");
    }

    /**
     * Show sensor details
     */
    public function show(Sensor $sensor)
    {
        // Check authorization
        if ($sensor->device->user_id !== Auth::id()) {
            abort(403);
        }

        $sensor->load(['device', 'readings' => function($query) {
            $query->orderBy('recorded_at', 'desc')->limit(50);
        }]);

        return view('sensors.show', compact('sensor'));
    }

    /**
     * Show edit form
     */
    public function edit(Sensor $sensor)
    {
        // Check authorization
        if ($sensor->device->user_id !== Auth::id()) {
            abort(403);
        }

        $devices = Device::where('user_id', Auth::id())->get();

        $sensorTypes = [
            'temperature' => 'Temperature',
            'humidity' => 'Humidity',
            'current' => 'Current',
            'voltage' => 'Voltage',
            'gas' => 'Gas',
            'pressure' => 'Pressure',
            'light' => 'Light',
            'motion' => 'Motion',
        ];

        return view('sensors.edit', compact('sensor', 'devices', 'sensorTypes'));
    }

    /**
     * Update sensor
     */
    public function update(Request $request, Sensor $sensor)
    {
        // Check authorization
        if ($sensor->device->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'sensor_name' => 'required|string|max:100',
            'sensor_type' => 'required|string|in:temperature,humidity,current,voltage,gas,pressure,light,motion',
            'unit' => 'required|string|max:20',
            'pin_number' => 'required|string|max:20',
            'min_threshold' => 'nullable|numeric',
            'max_threshold' => 'nullable|numeric',
            'is_active' => 'nullable|boolean',
        ]);

        $sensor->update($validated);

        ActivityLog::log('update_sensor', "Mengubah sensor {$sensor->sensor_name}", [
            'sensor_id' => $sensor->id,
        ]);

        return redirect()->route('sensors.index')
            ->with('success', "Sensor '{$sensor->sensor_name}' berhasil diupdate.");
    }

    /**
     * Delete sensor
     */
    public function destroy(Sensor $sensor)
    {
        // Check authorization
        if ($sensor->device->user_id !== Auth::id()) {
            abort(403);
        }

        // Only admin can delete
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $name = $sensor->sensor_name;
        $sensor->delete();

        ActivityLog::log('delete_sensor', "Menghapus sensor {$name}", [
            'sensor_id' => $sensor->id,
        ]);

        return redirect()->route('sensors.index')
            ->with('success', "Sensor '{$name}' berhasil dihapus.");
    }
}