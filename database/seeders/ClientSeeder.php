<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::create([
            'slug' => 'wahyu-riski',
            'template_name' => 'classic',
            'settings' => [
                'nama_pengantin_pria' => 'Wahyu',
                'nama_pengantin_wanita' => 'Riski',
                'tanggal_akad' => 'Rabu, 15 Maret 2023',
                'waktu_akad' => 'Pukul 10.00 WIB - Selesai',
                'waktu_resepsi' => 'Pukul 13.00 WIB - Selesai',
                'lokasi' => 'RT 10 RW 02, Desa Pajerukan, Kec. Kalibagor, Kab. Banyumas, Jawa Tengah 53191',
                'google_maps_url' => 'https://goo.gl/maps/ALZR6FJZU3kxVwN86',
                'bank_accounts' => [
                    ['bank' => 'Bank Central Asia', 'number' => '1234567891234', 'name' => 'Riski Siapa?']
                ],
                'no_telepon' => '0812345678',
                'countdown_date' => '2023-03-15 09:30:00',
            ],
            'assets' => [
                'header_bg' => 'templates/classic/assets/images/bg.webp',
                'groom_photo' => 'templates/classic/assets/images/cowo.webp',
                'bride_photo' => 'templates/classic/assets/images/cewe.webp',
                'music' => 'templates/classic/assets/music/pure-love-304010.mp3',
                'qris_image' => 'templates/classic/assets/images/donate.png',
                'gallery' => [
                    'https://picsum.photos/800/600?random=1',
                    'https://picsum.photos/800/600?random=2',
                    'https://picsum.photos/800/600?random=3',
                ]
            ],
            'is_active' => true,
        ]);
        
        Client::create([
            'slug' => 'budi-sari',
            'template_name' => 'classic',
            'settings' => [
                'nama_pengantin_pria' => 'Budi',
                'nama_pengantin_wanita' => 'Sari',
                'tanggal_akad' => 'Sabtu, 10 Juni 2023',
                'waktu_akad' => 'Pukul 09.00 WIB - Selesai',
                'waktu_resepsi' => 'Pukul 12.00 WIB - Selesai',
                'lokasi' => 'Jl. Merdeka No. 123, Jakarta',
                'google_maps_url' => 'https://goo.gl/maps/example',
                'bank_accounts' => [
                    ['bank' => 'Bank Mandiri', 'number' => '9876543210987', 'name' => 'Sari Cantika']
                ],
                'no_telepon' => '082112345678',
                'countdown_date' => '2023-06-10 08:30:00',
            ],
            'assets' => [
                'header_bg' => 'templates/classic/assets/images/bg.webp',
                'groom_photo' => 'templates/classic/assets/images/cowo.webp',
                'bride_photo' => 'templates/classic/assets/images/cewe.webp',
                'music' => 'templates/classic/assets/music/pure-love-304010.mp3',
                'gallery' => []
            ],
            'is_active' => true,
        ]);
        
        echo "✅ Sample clients created successfully!\n";
    }
}