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
        Schema::create('esp_sensors', function (Blueprint $table) {
            $table->id();
            $table->string('device_id')->index();
            $table->boolean('vibration_status')->default(false);
            $table->boolean('sound_status')->default(false);
            $table->integer('rat_count')->default(0);
            $table->string('location')->nullable();
            $table->timestamps();
            
            // Index untuk query yang sering dilakukan
            $table->index(['device_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esp_sensors');
    }
};
