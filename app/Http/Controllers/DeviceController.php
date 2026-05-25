<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DeviceController extends Controller
{
    // Tampilkan List Device
    public function index()
    {
        // Ambil data device milik user yang sedang login
        $devices = Device::where('user_id', Auth::id())->latest()->paginate(10);
        return view('devices.index', compact('devices'));
    }

    // Simpan Device Baru
    public function store(Request $request)
    {
        $request->validate([
            'device_name' => 'required|string|max:100',
            'device_code' => 'required|string|unique:devices,device_code|max:50',
            'location' => 'nullable|string|max:100',
            'device_type' => 'required|in:esp32,arduino,raspberry,other',
        ], [
            'device_code.unique' => 'Kode device ini sudah digunakan!',
        ]);

        Device::create([
            'user_id' => Auth::id(),
            'device_name' => $request->device_name,
            'device_code' => strtoupper($request->device_code), // Otomatis kapital
            'location' => $request->location,
            'device_type' => $request->device_type,
            'status' => 'offline', // Default status
        ]);

        return redirect()->route('devices.index')->with('success', 'Device berhasil ditambahkan.');
    }

    // Update Device
    public function update(Request $request, Device $device)
    {
        // Pastikan user hanya bisa update device sendiri
        abort_if($device->user_id !== Auth::id(), 403);

        $request->validate([
            'device_name' => 'required|string|max:100',
            'location' => 'nullable|string|max:100',
        ]);

        $device->update([
            'device_name' => $request->device_name,
            'location' => $request->location,
        ]);

        return redirect()->route('devices.index')->with('success', 'Device berhasil diupdate.');
    }

    // Hapus Device
    public function destroy(Device $device)
    {
        abort_if($device->user_id !== Auth::id(), 403);

        $device->delete();
        return redirect()->route('devices.index')->with('success', 'Device berhasil dihapus.');
    }
}