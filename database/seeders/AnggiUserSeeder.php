<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\AnggiUser;

class AnggiUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AnggiUser::updateOrCreate(
            ['email' => 'admin@anggi.local'],
            ['name' => 'Admin Anggi', 'password' => Hash::make('admin123'), 'role' => 'admin', 'device_id' => null]
        );

        AnggiUser::updateOrCreate(
            ['email' => 'petani@anggi.local'],
            ['name' => 'Petani Anggi', 'password' => Hash::make('petani123'), 'role' => 'petani', 'device_id' => 'ESP32_001']
        );

        AnggiUser::updateOrCreate(
            ['email' => 'bpp@anggi.local'],
            ['name' => 'BPP Anggi', 'password' => Hash::make('bpp123'), 'role' => 'bpp', 'device_id' => null]
        );
    }
}
