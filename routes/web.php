<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\RelayController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rute ini adalah rute utama yang mengembalikan tampilan untuk aplikasi.
| Rute-rute ini dimuat oleh RouteServiceProvider dalam grup yang
| berisi grup middleware "web".
|
*/

// Rute Publik (Tamu/Landing Page) - Opsional
Route::get('/', function () {
    return view('welcome');
});

// Rute yang Memerlukan Login (Autentikasi)
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Manajemen Perangkat IoT (Devices)
    Route::resource('devices', DeviceController::class);

    // 3. Monitoring Sensor Real-time
    Route::resource('sensors', SensorController::class);

    // 4. Kontrol Relay & Otomasi
    Route::get('/relay-control', [RelayController::class, 'index'])->name('relay.index');
    Route::post('/relay/toggle/{id}', [RelayController::class, 'toggle'])->name('relay.toggle');

    // 5. Alert / Notifikasi
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::get('/alerts/{alert}', [AlertController::class, 'show'])->name('alerts.show');
    Route::post('/alerts/{id}/read', [AlertController::class, 'markRead'])->name('alerts.read');
    Route::post('/alerts/{id}/resolve', [AlertController::class, 'resolve'])->name('alerts.resolve');
    Route::post('/alerts/{id}/reopen', [AlertController::class, 'reopen'])->name('alerts.reopen');
    Route::delete('/alerts/{id}', [AlertController::class, 'destroy'])->name('alerts.destroy');
    Route::get('/alerts/unread-count', [AlertController::class, 'getUnreadCount'])->name('alerts.unread-count');
    Route::post('/alerts/mark-all-read', [AlertController::class, 'markAllRead'])->name('alerts.mark-all-read');

    // 6. Riwayat Aktivitas (Logs)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // 7. Profil User
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

});

// --- API ROUTES FOR IOT DEVICES ---
Route::prefix('api')->middleware(['throttle:60,1'])->group(function () {
    
    // ===== CHART DATA (Real-time Graph) - Requires Auth =====
    Route::middleware('auth')->group(function () {
        Route::get('/chart-data/{sensor_id}', [App\Http\Controllers\Api\ChartController::class, 'getData']);
        Route::get('/chart-data-multiple', [App\Http\Controllers\Api\ChartController::class, 'getMultiple']);
        Route::get('/sensor-stats/{sensor_id}', [App\Http\Controllers\Api\ChartController::class, 'getStats']);
    });
    
    // ===== IOT DEVICE DATA (from ESP32) - Requires Device Token =====
    Route::middleware(['api_verify_device'])->group(function () {
        // Terima Data Sensor dari ESP32
        Route::post('/sensor-data', [App\Http\Controllers\Api\IoTController::class, 'storeSensorData']);
        
        // Cek Status Relay dari ESP32
        Route::get('/relay-status/{device_code}/{relay_name}', [App\Http\Controllers\Api\IoTController::class, 'getRelayStatus']);
        
        // Update Status Relay dari ESP32 (Sync)
        Route::post('/relay-control', [App\Http\Controllers\Api\IoTController::class, 'updateRelayFromHardware']);
    });

});

// Rute Breeze untuk Autentikasi (Login, Register, Logout)
require __DIR__.'/auth.php';