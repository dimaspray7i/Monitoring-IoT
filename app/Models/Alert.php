<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'message',
        'alert_level',
        'is_read',
        'is_resolved',
        'resolved_at',
        'resolved_by',
    ];

    protected $casts = [
        'is_read'     => 'boolean',
        'is_resolved' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    // ---- Relations ----
    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }

    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // ---- Scopes ----
    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeBySeverity($query, string $level)
    {
        return $query->where('alert_level', $level);
    }

    // ---- Helpers ----
    public function severityColor(): string
    {
        return match($this->alert_level) {
            'critical' => 'red',
            'high'     => 'orange',
            'medium'   => 'yellow',
            'low'      => 'blue',
            default    => 'gray',
        };
    }

    public function severityBadgeClass(): string
    {
        return match($this->alert_level) {
            'critical' => 'bg-red-500/20 text-red-400 border-red-500/30',
            'high'     => 'bg-orange-500/20 text-orange-400 border-orange-500/30',
            'medium'   => 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
            'low'      => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
            default    => 'bg-gray-500/20 text-gray-400 border-gray-500/30',
        };
    }
}