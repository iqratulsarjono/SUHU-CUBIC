<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard.
     */
    public function index()
    {
        $sensors = Sensor::where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('dashboard', compact('sensors'));
    }

    /**
     * Mengambil data sensor terbaru untuk dashboard.
     */
    public function data()
    {
        $sensors = Sensor::where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function ($sensor) {
                return [
                    'id' => $sensor->id,
                    'name' => $sensor->name,
                    'sensor_type' => $sensor->sensor_type,
                    'is_active' => $sensor->is_active,

                    'latest_reading' => [
                        'temperature' => $sensor->latest_temperature,
                        'humidity' => $sensor->latest_humidity,
                        'pressure' => $sensor->latest_pressure,
                        'altitude' => $sensor->latest_altitude,
                        'created_at' => $sensor->last_reading_at,
                    ],

                    // Pengaturan threshold sensor
                    'min_temperature' => $sensor->min_temperature,
                    'max_temperature' => $sensor->max_temperature,
                    'min_humidity' => $sensor->min_humidity,
                    'max_humidity' => $sensor->max_humidity,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $sensors,
        ]);
    }

    /**
     * Mengambil riwayat dan pengaturan detail sensor.
     */
    public function history(Sensor $sensor)
    {
        // Ambil 100 data riwayat terbaru.
        $readings = $sensor->readings()
            ->latest('created_at')
            ->limit(100)
            ->get()
            ->reverse()
            ->values();

        // Refresh data sensor dari database.
        $sensor->refresh();

        return response()->json([
            'success' => true,

            'sensor' => [
                'id' => $sensor->id,
                'name' => $sensor->name,
                'sensor_type' => $sensor->sensor_type,

                // Data pembacaan terbaru
                'temperature' => $sensor->latest_temperature,
                'humidity' => $sensor->latest_humidity,
                'pressure' => $sensor->latest_pressure,
                'altitude' => $sensor->latest_altitude,

                'last_reading_at' => $sensor->last_reading_at,

                // Threshold dari database
                'min_temperature' => $sensor->min_temperature,
                'max_temperature' => $sensor->max_temperature,
                'min_humidity' => $sensor->min_humidity,
                'max_humidity' => $sensor->max_humidity,
            ],

            // Riwayat pembacaan sensor
            'readings' => $readings,
        ]);
    }

    /**
     * Menyimpan pengaturan threshold sensor.
     */
    public function updateThresholds(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'min_temperature' => [
                'nullable',
                'numeric',
                'between:-50,100'
            ],

            'max_temperature' => [
                'nullable',
                'numeric',
                'between:-50,100'
            ],

            'min_humidity' => [
                'nullable',
                'numeric',
                'between:0,100'
            ],

            'max_humidity' => [
                'nullable',
                'numeric',
                'between:0,100'
            ],
        ]);

        // Validasi suhu minimum dan maksimum.
        if (
            isset($validated['min_temperature']) &&
            isset($validated['max_temperature']) &&
            $validated['min_temperature'] > $validated['max_temperature']
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Suhu minimum tidak boleh lebih besar dari suhu maksimum.',
            ], 422);
        }

        // Validasi kelembapan minimum dan maksimum.
        if (
            isset($validated['min_humidity']) &&
            isset($validated['max_humidity']) &&
            $validated['min_humidity'] > $validated['max_humidity']
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Kelembapan minimum tidak boleh lebih besar dari kelembapan maksimum.',
            ], 422);
        }

        // Simpan threshold ke database.
        $sensor->update($validated);

        // Ambil kembali nilai yang sudah tersimpan.
        $sensor->refresh();

        return response()->json([
            'success' => true,

            'message' => 'Pengaturan threshold ' . $sensor->name . ' berhasil disimpan.',

            'data' => [
                'min_temperature' => $sensor->min_temperature,
                'max_temperature' => $sensor->max_temperature,
                'min_humidity' => $sensor->min_humidity,
                'max_humidity' => $sensor->max_humidity,
            ],
        ]);
    }
}
