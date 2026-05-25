<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity',
        'description',
        'ip_address',
        'user_agent',
        'metadata',
        'activity_time',
    ];

    protected $casts = [
        'activity_time' => 'datetime',
        'metadata'      => 'array',
    ];

    // ---- Relations ----
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ---- Helpers ----
    public function activityIcon(): string
    {
        return match($this->activity) {
            'login'          => '🔐',
            'logout'         => '🚪',
            'control_relay'  => '⚡',
            'update_device'  => '✏️',
            'add_device'     => '➕',
            'delete_device'  => '🗑️',
            'resolve_alert'  => '✅',
            'add_sensor'     => '📡',
            'view_dashboard' => '📊',
            default          => '📝',
        ];
    }

    public function activityColor(): string
    {
        return match($this->activity) {
            'login'          => 'text-green-400',
            'logout'         => 'text-gray-400',
            'control_relay'  => 'text-blue-400',
            'update_device'  => 'text-yellow-400',
            'add_device'     => 'text-cyan-400',
            'delete_device'  => 'text-red-400',
            'resolve_alert'  => 'text-emerald-400',
            default          => 'text-white/60',
        ];
    }

    // ---- Static Logger ----
    public static function log(string $activity, string $description, array $metadata = []): self
    {
        return self::create([
            'user_id'       => auth()->id(),
            'activity'      => $activity,
            'description'   => $description,
            'ip_address'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
            'metadata'      => $metadata,
            'activity_time' => now(),
        ]);
    }
}