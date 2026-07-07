<?php
/**
 * Database Migration Checker
 * Letakkan di public/check-migration.php
 * Akses via: http://yourhost.com/check-migration.php
 */

try {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

    $table = 'esp_sensors';
    $columns = [
        'id',
        'device_id',
        'vibration_status',
        'sound_status',
        'speaker_status', // NEW COLUMN
        'rat_count',
        'location',
        'created_at',
        'updated_at'
    ];

    echo "<!DOCTYPE html>";
    echo "<html><head><title>Database Migration Check</title>";
    echo "<style>body{font-family:Arial;margin:20px;background:#f5f5f5}";
    echo ".container{background:white;padding:20px;border-radius:5px;max-width:600px}";
    echo ".ok{color:green;font-weight:bold}";
    echo ".error{color:red;font-weight:bold}";
    echo "table{width:100%;border-collapse:collapse;margin-top:15px}";
    echo "td{padding:10px;border:1px solid #ddd}";
    echo "th{background:#7c3aed;color:white;padding:10px}</style>";
    echo "</head><body><div class='container'>";
    
    echo "<h2>🔍 Database Schema Check</h2>";
    echo "<p>Checking table: <strong>$table</strong></p>";

    if (!\Illuminate\Support\Facades\Schema::hasTable($table)) {
        echo "<p class='error'>❌ Tabel $table TIDAK DITEMUKAN</p>";
        exit;
    }

    echo "<p class='ok'>✅ Tabel $table ditemukan</p>";
    echo "<h3>Kolom yang diperlukan:</h3>";
    echo "<table>";
    echo "<tr><th>Kolom</th><th>Status</th></tr>";

    $missing = [];
    foreach ($columns as $col) {
        $exists = \Illuminate\Support\Facades\Schema::hasColumn($table, $col);
        $status = $exists ? "<span class='ok'>✅ Ada</span>" : "<span class='error'>❌ Tidak Ada</span>";
        echo "<tr><td>$col</td><td>$status</td></tr>";
        
        if (!$exists) {
            $missing[] = $col;
        }
    }
    echo "</table>";

    if (empty($missing)) {
        echo "<p class='ok' style='margin-top:20px'>✅ Semua kolom lengkap! Schema OK.</p>";
    } else {
        echo "<p class='error' style='margin-top:20px'>❌ Kolom yang hilang: " . implode(', ', $missing) . "</p>";
        echo "<p>Jalankan command: <code>php artisan migrate</code></p>";
    }

    echo "<hr>";
    echo "<h3>Data Sample:</h3>";
    $sample = \App\Models\EspSensor::latest()->first();
    if ($sample) {
        echo "<pre>";
        echo json_encode($sample->toArray(), JSON_PRETTY_PRINT);
        echo "</pre>";
    } else {
        echo "<p>Belum ada data di tabel</p>";
    }

    echo "</div></body></html>";

} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
