<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PowerMeterDashboardController extends Controller
{
    public function index()
    {
        return view('power-meter.index');
    }

    public function data()
    {
        // DATA TERBARU UNTUK ELECTRICAL OVERVIEW
        $latest = Cache::get('power_meter.latest');

        // STATUS ESP32
        $online = false;

        if ($latest && !empty($latest['received_at'])) {
            $online = Carbon::parse($latest['received_at'])
                ->greaterThan(now()->subSeconds(30));
        }

        // RIWAYAT REALTIME UNTUK GRAFIK
        $history = Cache::get(
            'power_meter.realtime_history',
            []
        );

        return response()->json([
            'success' => true,
            'online' => $online,
            'latest' => $latest,
            'history' => $history,
        ]);
    }
}
