<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Client;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Default love story content
        $defaultChapters = [
            'love_story_chapter_1_title' => '💼 Awal Pertemuan Sederhana',
            'love_story_chapter_1_content' => 'Pada Januari 2025, Wahyu, seorang desainer grafis berusia 28 tahun, bertemu Riski, copywriter yang dikenal cerdas dan pendiam, dalam proyek branding perusahaan. Interaksi mereka di ruang rapat terbatas pada urusan kerja, penuh adab dan profesional. Tanpa Wahyu ketahui, Riski sebenarnya pernah melihat karya desain Wahyu di lomba nasional dua tahun lalu dan kagum dengan bakatnya. Namun, sesuai prinsipnya, Riski menjaga jarak dan hanya fokus pada tugas, menghindari interaksi yang tidak perlu.',
            'love_story_chapter_2_title' => '💞 Benih Cinta dalam Ujian',
            'love_story_chapter_2_content' => 'Memasuki Februari 2025, proyek mereka menghadapi krisis: klien menolak konsep awal dan mengancam membatalkan kontrak. Di tengah tekanan, Riski tampil dengan solusi kreatif yang menyelamatkan proyek, membuat Wahyu terkesan dengan ketenangan dan kecerdasannya. Diam-diam, Wahyu mulai memperhatikan Riski lebih dalam, terutama melalui unggahan media sosialnya yang penuh dengan nilai keimanan dan kesabaran. Merasa ada kesamaan visi, Wahyu beristikharah dan memutuskan memulai taaruf. Ia menghubungi seorang ustaz terpercaya sebagai perantara. Kejutan muncul saat Riski mengaku bahwa ia juga telah lama memperhatikan Wahyu, namun menahan diri hingga ada niat yang jelas, sebuah pengakuan yang membuat hati Wahyu hangat.',
            'love_story_chapter_3_title' => '💍 Langkah Menuju Ridha Allah',
            'love_story_chapter_3_content' => 'Proses taaruf berjalan penuh keikhlasan, dengan pendamping yang memastikan setiap langkah sesuai syariat. Wahyu dan Riski saling terbuka tentang impian membangun keluarga yang diridhai Allah. Namun, sebuah ujian datang: keluarga Riski ragu karena latar belakang ekonomi Wahyu yang sederhana. Di sinilah plot twist terungkap—Wahyu mempresentasikan rencana usaha sosial berbasis seni yang telah ia kembangkan diam-diam, menunjukkan visinya untuk memberi manfaat bagi umat. Presentasi itu meluluhkan hati keluarga Riski. Pada Maret 2025, setelah istikharah dan mendapat restu keluarga, Wahyu melamar Riski dalam acara sederhana namun penuh makna. Dengan niat tulus, mereka melangkah menuju pernikahan, yakin bahwa Allah telah merajut kisah mereka dengan indah.',
        ];

        // Update all existing clients with default love story content
        Client::all()->each(function ($client) use ($defaultChapters) {
            $settings = $client->settings ?? [];
            
            // Only add if not already present
            if (empty($settings['love_story_chapter_1_title'])) {
                $settings = array_merge($settings, $defaultChapters);
                $client->update(['settings' => $settings]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove love story fields from all clients
        Client::all()->each(function ($client) {
            $settings = $client->settings ?? [];
            
            unset(
                $settings['love_story_chapter_1_title'],
                $settings['love_story_chapter_1_content'],
                $settings['love_story_chapter_2_title'],
                $settings['love_story_chapter_2_content'],
                $settings['love_story_chapter_3_title'],
                $settings['love_story_chapter_3_content']
            );
            
            $client->update(['settings' => $settings]);
        });
    }
};
