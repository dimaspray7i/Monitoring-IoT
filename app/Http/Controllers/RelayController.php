<?php

namespace App\Http\Controllers;

use App\Models\Relay;
use App\Models\RelayLog;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RelayController extends Controller
{
    /**
     * Display all relays
     */
    public function index()
    {
        // Eager load device and logs to prevent N+1 queries
        $relays = Relay::whereHas('device.user', function($q) {
            $q->where('id', Auth::id());
        })
        ->with(['device', 'logs' => function($q) {
            $q->latest('action_time')->limit(5);
        }])
        ->get();
        
        return view('relays.index', compact('relays'));
    }

    /**
     * Toggle relay status via AJAX
     */
    public function toggle(Request $request, $id)
    {
        $relay = Relay::with('device')->findOrFail($id);
        
        // Security check
        if ($relay->device->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check user authorization
        if (!Auth::user()->isOperator()) {
            return response()->json(['error' => 'Insufficient permissions'], 403);
        }

        // Toggle status
        $newStatus = $relay->status === 'on' ? 'off' : 'on';
        $relay->update(['status' => $newStatus]);
        
        // Save log
        RelayLog::create([
            'relay_id' => $relay->id,
            'user_id' => Auth::id(),
            'action' => $newStatus,
            'source' => 'manual_dashboard',
            'notes' => "Manual toggle dari dashboard - {$newStatus}",
            'action_time' => now(),
        ]);

        // Log activity
        ActivityLog::log('control_relay', "Toggle {$relay->relay_name} menjadi {$newStatus}", [
            'relay_id' => $relay->id,
            'device_id' => $relay->device_id,
            'old_status' => $relay->status === 'on' ? 'off' : 'on',
            'new_status' => $newStatus,
        ]);

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'message' => "{$relay->relay_name} turned {$newStatus}"
        ]);
    }
}