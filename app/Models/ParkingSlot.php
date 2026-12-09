<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingSlot extends Model
{
    protected $fillable = [
        'slot_code',
        'slot_name',
        'status',
        'sensor_occupied',
        'reserved_at',
        'occupied_at',
    ];

    protected function casts(): array
    {
        return [
            'sensor_occupied' => 'boolean',
            'reserved_at' => 'datetime',
            'occupied_at' => 'datetime',
        ];
    }

    public function parkingSessions(): HasMany
    {
        return $this->hasMany(ParkingSession::class);
    }
}
