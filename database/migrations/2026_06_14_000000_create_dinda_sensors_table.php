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
        Schema::create('dinda_sensors', function (Blueprint $table) {
            $table->id();
            $table->string('device_id', 50)->index();
            $table->float('temperature')->nullable(); // Suhu dalam Celsius
            $table->float('humidity')->nullable(); // Kelembaban dalam %
            $table->float('uv_index')->nullable(); // UV Index
            $table->string('weather_code', 50)->nullable(); // Kode cuaca (contoh: 'sunny', 'cloudy', 'rainy')
            $table->string('location', 100)->nullable(); // Lokasi sensor
            $table->timestamps();
            
            // Index untuk query yang sering dilakukan
            $table->index(['device_id', 'created_at']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dinda_sensors');
    }
};
