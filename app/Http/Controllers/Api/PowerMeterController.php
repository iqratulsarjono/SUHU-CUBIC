<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PowerMeterReading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PowerMeterController extends Controller
{
    public function store(Request $request)
    {
        // 1. API KEY AUTHENTICATION
        $apiKey = config('services.power_meter.api_key');

        if (
            !$apiKey ||
            !hash_equals(
                $apiKey,
                (string) $request->header('X-API-KEY')
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized device',
            ], 401);
        }

        // 2. VALIDATION
        $validator = Validator::make($request->all(), [
            'voltage_a' => 'nullable|numeric',
            'voltage_b' => 'nullable|numeric',
            'voltage_c' => 'nullable|numeric',
            'voltage_ln_avg' => 'nullable|numeric',

            'voltage_ab' => 'nullable|numeric',
            'voltage_bc' => 'nullable|numeric',
            'voltage_ca' => 'nullable|numeric',
            'voltage_ll_avg' => 'nullable|numeric',

            'current_a' => 'nullable|numeric',
            'current_b' => 'nullable|numeric',
            'current_c' => 'nullable|numeric',
            'current_avg' => 'nullable|numeric',

            'power_a' => 'nullable|numeric',
            'power_b' => 'nullable|numeric',
            'power_c' => 'nullable|numeric',
            'power_total' => 'nullable|numeric',

            'reactive_a' => 'nullable|numeric',
            'reactive_b' => 'nullable|numeric',
            'reactive_c' => 'nullable|numeric',
            'reactive_total' => 'nullable|numeric',

            'apparent_a' => 'nullable|numeric',
            'apparent_b' => 'nullable|numeric',
            'apparent_c' => 'nullable|numeric',
            'apparent_total' => 'nullable|numeric',

            'pf_a' => 'nullable|numeric',
            'pf_b' => 'nullable|numeric',
            'pf_c' => 'nullable|numeric',
            'pf_total' => 'nullable|numeric',

            'frequency' => 'nullable|numeric',
            'energy_kwh' => 'nullable|numeric',
            'energy_mwh' => 'nullable|numeric',

            'device_ip' => 'nullable|ip',
            'device_mac' => 'nullable|string|max:30',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        // 3. UPDATE REALTIME CACHE
        $latestData = array_merge($validated, [
            'received_at' => now()->toIso8601String(),
        ]);

        // Cache data terbaru selama 1 hari.
        // Dashboard tetap bisa menampilkan data terakhir
        // walaupun ESP32 sementara terputus.
        Cache::put(
            'power_meter.latest',
            $latestData,
            now()->addDay()
        );

        // SIMPAN RIWAYAT REALTIME UNTUK GRAFIK
        $realtimeHistory = Cache::get(
            'power_meter.realtime_history',
            []
        );

        // Tambahkan pembacaan terbaru
        $realtimeHistory[] = $latestData;

        // Batasi maksimal 100 titik grafik
        if (count($realtimeHistory) > 100) {
            $realtimeHistory = array_slice(
                $realtimeHistory,
                -100
            );
        }

        // Simpan riwayat realtime ke Cache
        Cache::put(
            'power_meter.realtime_history',
            $realtimeHistory,
            now()->addDay()
        );

        // 4. CHECK DATABASE SAVE INTERVAL
        $lastSavedAt = Cache::get(
            'power_meter.last_saved_at'
        );

        $shouldSave = !$lastSavedAt ||
            Carbon::parse($lastSavedAt)
                ->addMinutes(15)
                ->lte(now());

        // 5. SAVE TO DATABASE EVERY 15 MINUTES
        if ($shouldSave) {

            // Lock mencegah dua request bersamaan
            // melakukan penyimpanan pada waktu yang sama.
            $saved = Cache::lock(
                'power_meter.database_save_lock',
                10
            )->get(function () use ($validated) {

                // Periksa kembali setelah mendapatkan lock.
                $lastSaved = Cache::get(
                    'power_meter.last_saved_at'
                );

                $due = !$lastSaved ||
                    Carbon::parse($lastSaved)
                        ->addMinutes(15)
                        ->lte(now());

                if (!$due) {
                    return false;
                }

                PowerMeterReading::create($validated);

                // Catat waktu setelah penyimpanan berhasil.
                Cache::forever(
                    'power_meter.last_saved_at',
                    now()->toIso8601String()
                );

                return true;
            });

            return response()->json([
                'success' => true,
                'message' => $saved
                    ? 'Data saved to database'
                    : 'Realtime data updated',
                'database_saved' => $saved,
            ], $saved ? 201 : 200);
        }

        // 6. NOT YET TIME TO SAVE
        return response()->json([
            'success' => true,
            'message' => 'Realtime data updated',
            'database_saved' => false,
        ], 200);
    }
}
