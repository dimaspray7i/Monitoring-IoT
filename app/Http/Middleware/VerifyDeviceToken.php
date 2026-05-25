<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Device;

class VerifyDeviceToken
{
    /**
     * Handle an incoming request to verify device API token
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // Get device code and token from request
        $deviceCode = $request->input('device_code') ?? $request->header('X-Device-Code');
        $token = $request->input('api_token') ?? $request->header('X-API-Token');

        if (!$deviceCode || !$token) {
            return response()->json([
                'error' => 'Missing device_code or api_token',
            ], 401);
        }

        // Verify device token
        $device = Device::where('device_code', $deviceCode)
            ->where('api_token', $token)
            ->first();

        if (!$device) {
            return response()->json([
                'error' => 'Invalid device credentials',
            ], 401);
        }

        // Attach device to request
        $request->merge(['authenticated_device' => $device]);

        return $next($request);
    }
}
