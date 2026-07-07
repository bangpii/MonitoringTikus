<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Client;

return new class extends Migration
{
    public function up(): void
    {
        // Update existing clients dengan default values
        $clients = Client::all();
        
        foreach ($clients as $client) {
            $settings = $client->settings ?? [];
            
            // Tambah field baru jika belum ada
            $settings['groom_order'] = $settings['groom_order'] ?? 'Putra ke-1';
            $settings['groom_father'] = $settings['groom_father'] ?? 'Bapak lorem ipsum';
            $settings['groom_mother'] = $settings['groom_mother'] ?? 'Ibu lorem ipsum';
            $settings['bride_order'] = $settings['bride_order'] ?? 'Putri ke-2';
            $settings['bride_father'] = $settings['bride_father'] ?? 'Bapak lorem ipsum';
            $settings['bride_mother'] = $settings['bride_mother'] ?? 'Ibu lorem ipsum';
            
            $client->update(['settings' => $settings]);
        }
    }

    public function down(): void
    {
        // Tidak perlu rollback karena hanya update JSON field
    }
};