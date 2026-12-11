<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensorReading extends Model
{
    protected $fillable = [
        'sensor_id',
        'temperature',
        'humidity',
        'pressure',
        'altitude',
    ];

    protected $casts = [
        'temperature' => 'float',
        'humidity' => 'float',
        'pressure' => 'float',
        'altitude' => 'float',
    ];

    public function sensor(): BelongsTo
    {
        return $this->belongsTo(Sensor::class);
    }
}