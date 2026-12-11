<?php

namespace App\Http\Controllers;

use App\Exports\SensorReadingsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PowerMeterReadingsExport;

class ExportController extends Controller
{
    public function sensorReadings(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];

        $filename = 'Laporan_Monitoring_Suhu_'
            . $startDate
            . '_sampai_'
            . $endDate
            . '.xlsx';

        return Excel::download(
            new SensorReadingsExport($startDate, $endDate),
            $filename
        );
    }

    public function powerMeterReadings(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];

        $filename = 'Laporan_Power_Meter_'
            . $startDate
            . '_sampai_'
            . $endDate
            . '.xlsx';

        return Excel::download(
            new PowerMeterReadingsExport($startDate, $endDate),
            $filename
        );
    }

}

