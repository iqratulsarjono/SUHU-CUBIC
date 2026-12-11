<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sensor extends Model
{
    protected $fillable = [
        'name',
        'sensor_type',
        'is_active',

        'latest_temperature',
        'latest_humidity',
        'latest_pressure',
        'latest_altitude',
        'last_reading_at',

        'min_temperature',
        'max_temperature',
        'min_humidity',
        'max_humidity',
    ];

    protected $casts = [
        'latest_temperature' => 'float',
        'latest_humidity' => 'float',
        'latest_pressure' => 'float',
        'latest_altitude' => 'float',
        'last_reading_at' => 'datetime',

        'min_temperature' => 'float',
        'max_temperature' => 'float',
        'min_humidity' => 'float',
        'max_humidity' => 'float',
    ];

    public function readings(): HasMany
    {
        return $this->hasMany(SensorReading::class);
    }

    public function latestReading(): HasOne
    {
        return $this->hasOne(SensorReading::class)
            ->latestOfMany();
    }
}
