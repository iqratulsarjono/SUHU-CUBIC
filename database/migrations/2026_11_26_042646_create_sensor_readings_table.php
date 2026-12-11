<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('sensor_readings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sensor_id')
                ->constrained('sensors')
                ->cascadeOnDelete();

            $table->decimal('temperature', 8, 2);
            $table->decimal('humidity', 8, 2)->nullable();
            $table->decimal('pressure', 10, 2);
            $table->decimal('altitude', 10, 2)->nullable();

            $table->timestamps();

            $table->index(['sensor_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_readings');
    }
};
