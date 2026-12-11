<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PowerMeterReading extends Model
{
    protected $fillable = [
        'voltage_a',
        'voltage_b',
        'voltage_c',
        'voltage_ln_avg',

        'voltage_ab',
        'voltage_bc',
        'voltage_ca',
        'voltage_ll_avg',

        'current_a',
        'current_b',
        'current_c',
        'current_avg',

        'power_a',
        'power_b',
        'power_c',
        'power_total',

        'reactive_a',
        'reactive_b',
        'reactive_c',
        'reactive_total',

        'apparent_a',
        'apparent_b',
        'apparent_c',
        'apparent_total',

        'pf_a',
        'pf_b',
        'pf_c',
        'pf_total',

        'frequency',
        'energy_kwh',
        'energy_mwh',

        'device_ip',
        'device_mac',
    ];
}
