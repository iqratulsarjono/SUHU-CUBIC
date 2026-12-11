<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SensorReadingsExport implements Export, WithMultipleSheets
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function sheets(): array
    {
        $sheets = [];

        for ($sensorId = 1; $sensorId <= 10; $sensorId++) {
            $sheets[] = new SensorSheetExport(
                $sensorId,
                $this->startDate,
                $this->endDate
            );
        }

        return $sheets;
    }
}