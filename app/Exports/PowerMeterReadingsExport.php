<?php

namespace App\Exports;

use App\Models\PowerMeterReading;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Database\Eloquent\Builder;

class PowerMeterReadingsExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query(): Builder
    {
        return PowerMeterReading::query()
            ->whereBetween('created_at', [
                $this->startDate . ' 00:00:00',
                $this->endDate . ' 23:59:59',
            ])
            ->orderBy('created_at', 'asc');
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Pengukuran',

            'Voltage L1-N (V)',
            'Voltage L2-N (V)',
            'Voltage L3-N (V)',
            'Voltage Average L-N (V)',

            'Voltage L1-L2 (V)',
            'Voltage L2-L3 (V)',
            'Voltage L3-L1 (V)',
            'Voltage Average L-L (V)',

            'Current L1 (A)',
            'Current L2 (A)',
            'Current L3 (A)',
            'Current Average (A)',

            'Active Power L1 (kW)',
            'Active Power L2 (kW)',
            'Active Power L3 (kW)',
            'Active Power Total (kW)',

            'Reactive Power L1 (kVAR)',
            'Reactive Power L2 (kVAR)',
            'Reactive Power L3 (kVAR)',
            'Reactive Power Total (kVAR)',

            'Apparent Power L1 (kVA)',
            'Apparent Power L2 (kVA)',
            'Apparent Power L3 (kVA)',
            'Apparent Power Total (kVA)',

            'Power Factor L1',
            'Power Factor L2',
            'Power Factor L3',
            'Power Factor Total',

            'Frequency (Hz)',
            'Energy (kWh)',
            'Energy (MWh)',

            'ESP32 IP',
            'ESP32 MAC',
        ];
    }

    public function map($reading): array
    {
        static $number = 0;
        $number++;

        return [
            $number,
            $reading->created_at
                ? $reading->created_at->format('d-m-Y H:i:s')
                : '',

            $reading->voltage_a,
            $reading->voltage_b,
            $reading->voltage_c,
            $reading->voltage_ln_avg,

            $reading->voltage_ab,
            $reading->voltage_bc,
            $reading->voltage_ca,
            $reading->voltage_ll_avg,

            $reading->current_a,
            $reading->current_b,
            $reading->current_c,
            $reading->current_avg,

            $reading->power_a,
            $reading->power_b,
            $reading->power_c,
            $reading->power_total,

            $reading->reactive_a,
            $reading->reactive_b,
            $reading->reactive_c,
            $reading->reactive_total,

            $reading->apparent_a,
            $reading->apparent_b,
            $reading->apparent_c,
            $reading->apparent_total,

            $reading->pf_a,
            $reading->pf_b,
            $reading->pf_c,
            $reading->pf_total,

            $reading->frequency,
            $reading->energy_kwh,
            $reading->energy_mwh,

            $reading->device_ip,
            $reading->device_mac,
        ];
    }
}
