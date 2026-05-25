<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class AlertController extends Controller
{
    /**
     * Display all alerts
     */
    public function index(Request $request)
    {
        $query = Alert::whereHas('sensor.device.user', function($q) {
            $q->where('id', Auth::id());
        });

        // Filter by severity
        if ($request->has('severity') && $request->severity) {
            $query->where('alert_level', $request->severity);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'unresolved') {
                $query->where('is_resolved', false);
            } elseif ($request->status === 'resolved') {
                $query->where('is_resolved', true);
            }
        }

        // Filter by read status
        if ($request->has('read')) {
            if ($request->read === 'unread') {
                $query->where('is_read', false);
            } elseif ($request->read === 'read') {
                $query->where('is_read', true);
            }
        }

        $alerts = $query->latest()->paginate(20);

        return view('alerts.index', compact('alerts'));
    }

    /**
     * Show single alert
     */
    public function show(Alert $alert)
    {
        // Check authorization
        if ($alert->sensor->device->user_id !== Auth::id()) {
            abort(403);
        }

        $alert->update(['is_read' => true]);

        return view('alerts.show', compact('alert'));
    }

    /**
     * Mark alert as read (AJAX)
     */
    public function markRead($id)
    {
        $alert = Alert::findOrFail($id);

        // Security check
        if ($alert->sensor->device->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $alert->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Resolve alert
     */
    public function resolve(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);

        // Security check
        if ($alert->sensor->device->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check user authorization
        if (!Auth::user()->isOperator()) {
            return response()->json(['error' => 'Insufficient permissions'], 403);
        }

        $alert->update([
            'is_resolved' => true,
            'resolved_at' => now(),
            'resolved_by' => Auth::id(),
        ]);

        // Log activity
        ActivityLog::log('resolve_alert', "Menyelesaikan alert: {$alert->message}", [
            'alert_id' => $alert->id,
            'sensor_id' => $alert->sensor_id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alert resolved successfully'
            ]);
        }

        return redirect()->route('alerts.index')->with('success', 'Alert resolved successfully');
    }

    /**
     * Reopen alert
     */
    public function reopen(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);

        // Security check
        if ($alert->sensor->device->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check user authorization
        if (!Auth::user()->isOperator()) {
            return response()->json(['error' => 'Insufficient permissions'], 403);
        }

        $alert->update([
            'is_resolved' => false,
            'resolved_at' => null,
            'resolved_by' => null,
        ]);

        // Log activity
        ActivityLog::log('reopen_alert', "Membuka kembali alert: {$alert->message}", [
            'alert_id' => $alert->id,
            'sensor_id' => $alert->sensor_id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alert reopened successfully'
            ]);
        }

        return redirect()->route('alerts.index')->with('success', 'Alert reopened successfully');
    }

    /**
     * Delete alert
     */
    public function destroy($id)
    {
        $alert = Alert::findOrFail($id);

        // Security check
        if ($alert->sensor->device->user_id !== Auth::id()) {
            abort(403);
        }

        // Only admin can delete alerts
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $alert->delete();

        return redirect()->route('alerts.index')->with('success', 'Alert deleted successfully');
    }

    /**
     * Get unread alerts count
     */
    public function getUnreadCount()
    {
        $count = Alert::whereHas('sensor.device.user', function($q) {
            $q->where('id', Auth::id());
        })->where('is_read', false)->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Mark all as read
     */
    public function markAllRead()
    {
        Alert::whereHas('sensor.device.user', function($q) {
            $q->where('id', Auth::id());
        })->where('is_read', false)->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * SIMULASI: Trigger Alert Manual (Untuk Testing UI)
     * Nanti ini diganti oleh data dari ESP32/API
     */
    public function triggerTest(Request $request)
    {
        $sensor = \App\Models\Sensor::first(); // Ambil sensor pertama yang ada
        
        if (!$sensor) {
            return response()->json(['error' => 'No sensor found'], 404);
        }

        $alert = Alert::create([
            'sensor_id' => $sensor->id,
            'message' => 'Suhu Ruangan Melebihi Batas Normal! (' . rand(40, 60) . '°C)',
            'alert_level' => 'critical',
            'is_read' => false,
            'is_resolved' => false
        ]);

        return response()->json([
            'success' => true,
            'alert' => $alert
        ]);
    }
}