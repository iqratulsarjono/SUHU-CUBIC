<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->decimal('latest_temperature', 8, 2)->nullable();
            $table->decimal('latest_humidity', 8, 2)->nullable();
            $table->decimal('latest_pressure', 10, 2)->nullable();
            $table->decimal('latest_altitude', 10, 2)->nullable();
            $table->timestamp('last_reading_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->dropColumn([
                'latest_temperature',
                'latest_humidity',
                'latest_pressure',
                'latest_altitude',
                'last_reading_at',
            ]);
        });
    }
};
