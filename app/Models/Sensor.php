<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'sensor_name',
        'sensor_type',
        'unit',
        'pin_number',
        'min_threshold',
        'max_threshold',
        'is_active',
    ];

    protected $casts = [
        'min_threshold' => 'decimal:2',
        'max_threshold' => 'decimal:2',
        'is_active'     => 'boolean',
    ];

    // ---- Relations ----
    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function readings()
    {
        return $this->hasMany(SensorReading::class)->orderBy('recorded_at', 'desc');
    }

    public function latestReading()
    {
        return $this->hasOne(SensorReading::class)->latestOfMany('recorded_at');
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    // ---- Helpers ----
    public function currentValue(): ?float
    {
        return $this->latestReading?->value;
    }

    public function getStatus(): string
    {
        $value = $this->currentValue();
        if ($value === null) return 'unknown';

        if ($this->max_threshold && $value > $this->max_threshold) return 'critical';
        if ($this->min_threshold && $value < $this->min_threshold) return 'warning';
        if ($this->max_threshold && $value > ($this->max_threshold * 0.9)) return 'warning';

        return 'normal';
    }

    public function typeIcon(): string
    {
        return match($this->sensor_type) {
            'temperature' => '🌡️',
            'humidity'    => '💧',
            'current'     => '⚡',
            'voltage'     => '🔌',
            'gas'         => '💨',
            'pressure'    => '🔵',
            'light'       => '💡',
            'motion'      => '🏃',
            default       => '📡',
        };
    }

    // ---- Scopes ----
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('sensor_type', $type);
    }
}