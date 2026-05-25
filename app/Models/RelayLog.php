<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelayLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'relay_id',
        'user_id',
        'action',
        'source',
        'notes',
    ];

    protected $casts = [
        'action_time' => 'datetime',
    ];

    public function relay()
    {
        return $this->belongsTo(Relay::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}