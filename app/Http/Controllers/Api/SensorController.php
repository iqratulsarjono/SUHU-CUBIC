<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function store(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'temperature' => 'required|numeric',
            'humidity' => 'nullable|numeric',
            'pressure' => 'required|numeric',
            'altitude' => 'nullable|numeric',
        ]);

        $sensor->update([
            'latest_temperature' => $validated['temperature'],
            'latest_humidity' => $validated['humidity'] ?? null,
            'latest_pressure' => $validated['pressure'],
            'latest_altitude' => $validated['altitude'] ?? null,
            'last_reading_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data sensor berhasil diperbarui',
            'data' => [
                'sensor_id' => $sensor->id,
                'temperature' => $sensor->latest_temperature,
                'humidity' => $sensor->latest_humidity,
                'pressure' => $sensor->latest_pressure,
                'altitude' => $sensor->latest_altitude,
                'last_reading_at' => $sensor->last_reading_at,
            ],
        ]);
    }
}
