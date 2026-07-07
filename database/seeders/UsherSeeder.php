<?php

namespace Database\Seeders;

use App\Models\Usher;
use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first client, jika ada
        $client = Client::first();

        if ($client) {
            // Create sample usher untuk first client
            Usher::create([
                'client_id' => $client->id,
                'name' => 'Usher Demo',
                'username' => 'usher_demo',
                'password' => Hash::make('password123')
            ]);

            echo "✅ Sample Usher created for client: {$client->slug}\n";
            echo "   Username: usher_demo\n";
            echo "   Password: password123\n";
        } else {
            echo "⚠️ No clients found. Please create a client first.\n";
        }
    }
}
