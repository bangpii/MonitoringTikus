<?php

namespace Database\Seeders;

use App\Models\EspSensor;
use Illuminate\Database\Seeder;

class EspSensorTestSeeder extends Seeder
{
    /**
     * Run the database seeds - create test data for ESP32_001
     */
    public function run(): void
    {
        // Create 30 test records for ESP32_001
        for ($i = 0; $i < 30; $i++) {
            EspSensor::create([
                'device_id' => 'ESP32_001',
                'vibration_status' => rand(0, 1) === 1,
                'sound_status' => rand(0, 1) === 1,
                'speaker_status' => rand(0, 1) === 1,
                'rat_count' => rand(5, 150),
                'location' => 'Test Location',
                'created_at' => now()->subMinutes(30 - $i),
                'updated_at' => now()->subMinutes(30 - $i),
            ]);
        }
    }
}
