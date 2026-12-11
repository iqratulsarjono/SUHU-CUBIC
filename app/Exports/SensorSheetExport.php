<?php

namespace App\Exports;

use App\Models\SensorReading;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SensorSheetExport implements
    FromCollection,
    WithHeadings,
    WithTitle,
    ShouldAutoSize
{
    protected int $sensorId;
    protected string $startDate;
    protected string $endDate;

    public function __construct(
        int $sensorId,
        string $startDate,
        string $endDate
    ) {
        $this->sensorId = $sensorId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection(): \Illuminate\Support\Enumerable
    {
        return SensorReading::where('sensor_id', $this->sensorId)
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($reading) {
                return [
                    'tanggal' => $reading->created_at->format('Y-m-d'),
                    'waktu' => $reading->created_at->format('H:i:s'),
                    'suhu' => $reading->temperature,
                    'kelembapan' => $reading->humidity,
                    'tekanan' => $reading->pressure,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Waktu',
            'Suhu (°C)',
            'Kelembapan (%)',
            'Tekanan (hPa)',
        ];
    }

    public function title(): string
    {
        return 'Suhu ' . $this->sensorId;
    }
}