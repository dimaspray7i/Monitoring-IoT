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
        'is_active' => 'boolean',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function readings()
    {
        return $this->hasMany(SensorReading::class)->orderBy('recorded_at', 'desc');
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}