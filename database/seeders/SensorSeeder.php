<?php

namespace Database\Seeders;

use App\Models\Sensor;
use Illuminate\Database\Seeder;

class SensorSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Sensor::updateOrCreate(
                ['name' => "Suhu {$i}"],
                [
                    'sensor_type' => 'BME280',
                    'is_active' => true,
                ]
            );
        }
    }
}
