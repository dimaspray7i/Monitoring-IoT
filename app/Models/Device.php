<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_name',
        'device_code',
        'location',
        'status',
        'device_type',
        'ip_address',
        'api_token',
        'last_seen',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
        'is_active' => 'boolean',
    ];

    // ---- Relations ----
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sensors()
    {
        return $this->hasMany(Sensor::class);
    }

    public function activeSensors()
    {
        return $this->hasMany(Sensor::class)->where('is_active', true);
    }

    public function relays()
    {
        return $this->hasMany(Relay::class);
    }

    public function activeRelays()
    {
        return $this->hasMany(Relay::class)->where('is_active', true);
    }

    // ---- Helpers ----
    public function isOnline(): bool
    {
        return $this->status === 'online';
    }

    public function lastSeenHuman(): string
    {
        if (!$this->last_seen) return 'Tidak diketahui';
        return $this->last_seen->diffForHumans();
    }

    public function typeLabel(): string
    {
        return match($this->device_type) {
            'esp32'     => 'ESP32',
            'arduino'   => 'Arduino',
            'raspberry' => 'Raspberry Pi',
            default     => 'Other',
        };
    }

    // ---- Scopes ----
    public function scopeOnline($query)
    {
        return $query->where('status', 'online');
    }

    public function scopeOffline($query)
    {
        return $query->where('status', 'offline');
    }
}