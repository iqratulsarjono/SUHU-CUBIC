<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('power_meter_readings', function (Blueprint $table) {
            $table->id();

            // Voltage L-N
            $table->double('voltage_a')->nullable();
            $table->double('voltage_b')->nullable();
            $table->double('voltage_c')->nullable();
            $table->double('voltage_ln_avg')->nullable();

            // Voltage L-L
            $table->double('voltage_ab')->nullable();
            $table->double('voltage_bc')->nullable();
            $table->double('voltage_ca')->nullable();
            $table->double('voltage_ll_avg')->nullable();

            // Current
            $table->double('current_a')->nullable();
            $table->double('current_b')->nullable();
            $table->double('current_c')->nullable();
            $table->double('current_avg')->nullable();

            // Active Power
            $table->double('power_a')->nullable();
            $table->double('power_b')->nullable();
            $table->double('power_c')->nullable();
            $table->double('power_total')->nullable();

            // Reactive Power
            $table->double('reactive_a')->nullable();
            $table->double('reactive_b')->nullable();
            $table->double('reactive_c')->nullable();
            $table->double('reactive_total')->nullable();

            // Apparent Power
            $table->double('apparent_a')->nullable();
            $table->double('apparent_b')->nullable();
            $table->double('apparent_c')->nullable();
            $table->double('apparent_total')->nullable();

            // Power Factor
            $table->double('pf_a')->nullable();
            $table->double('pf_b')->nullable();
            $table->double('pf_c')->nullable();
            $table->double('pf_total')->nullable();

            // Frequency and Energy
            $table->double('frequency')->nullable();
            $table->double('energy_kwh')->nullable();
            $table->double('energy_mwh')->nullable();

            // ESP32 Information
            $table->string('device_ip', 45)->nullable();
            $table->string('device_mac', 30)->nullable();

            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('power_meter_readings');
    }
};
