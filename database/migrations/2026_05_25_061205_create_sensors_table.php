<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->onDelete('cascade');
            $table->string('sensor_name');
            $table->enum('sensor_type', [
                'temperature',
                'humidity',
                'current',
                'voltage',
                'gas',
                'pressure',
                'light',
                'motion',
                'other'
            ]);
            $table->string('unit')->default('°C'); // °C, %, A, V, ppm, bar, lux
            $table->string('pin_number')->nullable();
            $table->decimal('min_threshold', 10, 2)->nullable();
            $table->decimal('max_threshold', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensors');
    }
};