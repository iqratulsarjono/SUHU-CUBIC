<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->decimal('min_temperature', 8, 2)->nullable();
            $table->decimal('max_temperature', 8, 2)->nullable();

            $table->decimal('min_humidity', 8, 2)->nullable();
            $table->decimal('max_humidity', 8, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->dropColumn([
                'min_temperature',
                'max_temperature',
                'min_humidity',
                'max_humidity',
            ]);
        });
    }
};