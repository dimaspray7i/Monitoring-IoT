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
    Route::post('/alerts/read/{id}', [AlertController::class, 'markRead'])->name('alerts.read');

    // 6. Riwayat Aktivitas (Logs)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // 7. Profil User
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

});

// Rute Breeze untuk Autentikasi (Login, Register, Logout)
require __DIR__.'/auth.php';