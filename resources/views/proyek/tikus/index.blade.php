@extends('layouts.tikus')

@section('title', 'Monitoring Tikus - ESP32 Sensor Monitor')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">📊 ESP32 Sensor Monitor</h1>
        <div class="flex flex-col gap-4 md:flex-row md:justify-between md:items-center">
            <div>
                <p class="text-gray-600">Real-time monitoring for vibration, sound, speaker, and rat count detection</p>
                <p class="text-gray-600 mt-2">Halo, {{ $tikusUser->name ?? 'Pengguna' }}. Role: <strong>{{ strtoupper($tikusUser->role ?? 'GUEST') }}</strong></p>
                @php
                    $roleMessage = match($tikusUser->role ?? 'guest') {
                        'admin' => 'Sebagai Admin, Anda dapat memantau semua device dan mendukung keputusan teknis.',
                        'petani' => 'Sebagai Petani, fokus pada kondisi lapangan dan rekomendasi pengendalian tikus.',
                        'bpp' => 'Sebagai BPP, gunakan dashboard ini untuk analisis dan dukungan di lapangan.',
                        default => 'Gunakan dashboard ini untuk memantau status sensor.',
                    };
                @endphp
                <p class="text-sm text-gray-500 mt-2">{{ $roleMessage }}</p>
            </div>
            <form method="POST" action="{{ route('tikus.logout') }}" class="w-full md:w-auto">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-xl transition">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Latest Sensor Status -->
    @if($latestSensor)
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Vibration Status -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 {{ $latestSensor->vibration_status ? 'border-red-500' : 'border-green-500' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">GETARAN</p>
                    <h3 class="text-2xl font-bold {{ $latestSensor->vibration_status ? 'text-red-600' : 'text-green-600' }}">
                        {{ $latestSensor->vibration_status ? 'TERDETEKSI' : 'NORMAL' }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">{{ $latestSensor->updated_at->format('H:i:s') }}</p>
                </div>
                <div class="text-4xl">
                    {{ $latestSensor->vibration_status ? '⚠️' : '✅' }}
                </div>
            </div>
        </div>

        <!-- Sound Status -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 {{ $latestSensor->sound_status ? 'border-orange-500' : 'border-green-500' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">SUARA</p>
                    <h3 class="text-2xl font-bold {{ $latestSensor->sound_status ? 'text-orange-600' : 'text-green-600' }}">
                        {{ $latestSensor->sound_status ? 'TERDETEKSI' : 'NORMAL' }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">{{ $latestSensor->updated_at->format('H:i:s') }}</p>
                </div>
                <div class="text-4xl">
                    {{ $latestSensor->sound_status ? '🔊' : '🔇' }}
                </div>
            </div>
        </div>

        <!-- Speaker Status -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 {{ isset($latestSensor->speaker_status) && $latestSensor->speaker_status ? 'border-purple-500' : 'border-gray-500' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">SPEAKER</p>
                    <h3 class="text-2xl font-bold {{ isset($latestSensor->speaker_status) && $latestSensor->speaker_status ? 'text-purple-600' : 'text-gray-600' }}">
                        {{ isset($latestSensor->speaker_status) && $latestSensor->speaker_status ? 'AKTIF' : 'TIDAK AKTIF' }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">{{ $latestSensor->updated_at->format('H:i:s') }}</p>
                </div>
                <div class="text-4xl">
                    {{ isset($latestSensor->speaker_status) && $latestSensor->speaker_status ? '🔈' : '🔇' }}
                </div>
            </div>
        </div>

        <!-- Rat Count -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-1">JUMLAH TIKUS</p>
                    <h3 class="text-4xl font-bold text-blue-600">{{ $latestSensor->rat_count }}</h3>
                    <p class="text-xs text-gray-500 mt-2">{{ $latestSensor->updated_at->format('H:i:s') }}</p>
                </div>
                <div class="text-5xl">🐭</div>
            </div>
        </div>
    </div>
    @else
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8">
        <p class="text-yellow-800">⚠️ Belum ada data sensor. Pastikan ESP32 sudah mengirim data.</p>
    </div>
    @endif

    <!-- Device Information -->
    @if($latestSensor)
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">📍 Informasi Device</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 text-sm">Device ID:</p>
                <p class="text-lg font-mono text-gray-800">{{ $latestSensor->device_id }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Lokasi:</p>
                <p class="text-lg font-mono text-gray-800">{{ $latestSensor->location ?? 'Tidak ditentukan' }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Terakhir Update:</p>
                <p class="text-lg font-mono text-gray-800">{{ $latestSensor->updated_at->format('d-m-Y H:i:s') }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Status:</p>
                <p class="text-lg font-mono">
                    @if($latestSensor->updated_at->diffInMinutes() < 5)
                        <span class="text-green-600 font-bold">🟢 Online</span>
                    @elseif($latestSensor->updated_at->diffInMinutes() < 15)
                        <span class="text-yellow-600 font-bold">🟡 Idle</span>
                    @else
                        <span class="text-red-600 font-bold">🔴 Offline</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Rekomendasi Pengendalian Tikus -->
    @if($latestSensor)
    <div class="mb-8">
        @php
            $ratCount = $latestSensor->rat_count;
            $recommendation = '';
            $bgColor = '';
            $borderColor = '';
            $textColor = '';
            $icon = '';

            if ($ratCount <= 20) {
                $recommendation = '✅ Rekomendasi untuk tetap melakukan pemantauan secara berkala';
                $bgColor = 'bg-green-50';
                $borderColor = 'border-green-300';
                $textColor = 'text-green-800';
                $icon = '🔍';
            } elseif ($ratCount < 100) {
                $recommendation = '⚠️ Rekomendasi prioritaskan perangkap masal';
                $bgColor = 'bg-yellow-50';
                $borderColor = 'border-yellow-300';
                $textColor = 'text-yellow-800';
                $icon = '🪤';
            } else {
                $recommendation = '🚨 Rekomendasi lakukan pengasapan (fumigasi) pada lubang aktif dan aplikasi rodentisida di area terbatas';
                $bgColor = 'bg-red-50';
                $borderColor = 'border-red-300';
                $textColor = 'text-red-800';
                $icon = '💨';
            }
        @endphp

        <div class="{{ $bgColor }} border-2 {{ $borderColor }} rounded-lg p-6">
            <div class="flex items-start space-x-4">
                <div class="text-4xl">{{ $icon }}</div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold {{ $textColor }} mb-2">Rekomendasi Pengendalian Tikus</h3>
                    <p class="text-lg {{ $textColor }} font-semibold mb-2">{{ $recommendation }}</p>
                    <div class="mt-4 p-4 {{ str_replace('50', '100', $bgColor) }} rounded">
                        <p class="text-sm {{ $textColor }}">
                            <strong>Jumlah tikus terdeteksi:</strong> {{ $ratCount }} ekor
                        </p>
                        <div class="mt-3">
                            <div class="w-full bg-gray-300 rounded-full h-2">
                                <div class="h-2 rounded-full {{ $ratCount <= 20 ? 'bg-green-500 w-1/4' : ($ratCount < 100 ? 'bg-yellow-500 w-1/2' : 'bg-red-500 w-full') }}"></div>
                            </div>
                            <div class="flex justify-between text-xs {{ $textColor }} mt-2">
                                <span>0</span>
                                <span>20</span>
                                <span>100</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 text-sm {{ $textColor }}">
                        <p><strong>Kategori:</strong> 
                            @if($ratCount <= 20)
                                <span class="bg-green-200 px-3 py-1 rounded-full">Rendah - Pemantauan</span>
                            @elseif($ratCount < 100)
                                <span class="bg-yellow-200 px-3 py-1 rounded-full">Sedang - Perangkap Masal</span>
                            @else
                                <span class="bg-red-200 px-3 py-1 rounded-full">Tinggi - Fumigasi</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- All Sensors Table -->
    @if($sensors && count($sensors) > 0)
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">📋 Semua Perangkat</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-purple-500 to-purple-600 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Device ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Lokasi</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold">Getaran</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold">Suara</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold">Speaker</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold">Tikus</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Rekomendasi</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Update</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($sensors as $sensor)
                    <tr class="hover:bg-purple-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-mono text-gray-800">{{ $sensor->device_id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $sensor->location ?? '-' }}</td>
                        <td class="px-4 py-3 text-center text-sm">
                            <span class="inline-block">
                                {{ $sensor->vibration_status ? '⚠️ Ya' : '✅ Tidak' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center text-sm">
                            <span class="inline-block">
                                {{ $sensor->sound_status ? '🔊 Ya' : '🔇 Tidak' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center text-sm">
                            <span class="inline-block">
                                {{ isset($sensor->speaker_status) && $sensor->speaker_status ? '🔈 Aktif' : '🔇 Tidak' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold">
                                {{ $sensor->rat_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @php
                                $ratCount = $sensor->rat_count;
                                if ($ratCount <= 20) {
                                    $rec = '✅ Pemantauan';
                                    $class = 'bg-green-100 text-green-800';
                                } elseif ($ratCount < 100) {
                                    $rec = '⚠️ Perangkap Masal';
                                    $class = 'bg-yellow-100 text-yellow-800';
                                } else {
                                    $rec = '🚨 Fumigasi';
                                    $class = 'bg-red-100 text-red-800';
                                }
                            @endphp
                            <span class="inline-block {{ $class }} px-3 py-1 rounded-full text-sm">
                                {{ $rec }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $sensor->updated_at->format('d-m H:i') }}
                        </td>
                        <td class="px-4 py-3 text-center text-sm">
                            @if($sensor->updated_at->diffInMinutes() < 5)
                                <span class="text-green-600 font-bold">🟢</span>
                            @elseif($sensor->updated_at->diffInMinutes() < 15)
                                <span class="text-yellow-600 font-bold">🟡</span>
                            @else
                                <span class="text-red-600 font-bold">🔴</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- API Documentation -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">📚 API Documentation</h2>
        <div class="space-y-4">
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>POST</strong> /api/tikus/sensor/store</p>
                <p class="text-xs text-gray-600 mt-1">Mengirim data sensor baru (vibration_status, sound_status, speaker_status, rat_count, location)</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>GET</strong> /api/tikus/sensor/latest/{device_id}</p>
                <p class="text-xs text-gray-600 mt-1">Ambil data sensor terbaru dari device</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>GET</strong> /api/tikus/sensor/all</p>
                <p class="text-xs text-gray-600 mt-1">Ambil semua data sensor terbaru</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>PUT</strong> /api/tikus/sensor/speaker-status/{device_id}</p>
                <p class="text-xs text-gray-600 mt-1">Update status speaker (true/false)</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>POST</strong> /api/tikus/sensor/toggle-speaker/{device_id}</p>
                <p class="text-xs text-gray-600 mt-1">Toggle status speaker (aktif/tidak aktif)</p>
            </div>
        </div>
    </div>

    <!-- Test API Button -->
    <div class="mt-8 text-center">
        <a href="#" onclick="testApi()" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg">
            🧪 Test API
        </a>
    </div>
</div>

<script>
function testApi() {
    // Example test data
    const testData = {
        device_id: 'ESP32_TEST_' + Date.now(),
        vibration_status: Math.random() > 0.5,
        sound_status: Math.random() > 0.5,
        speaker_status: Math.random() > 0.5,
        rat_count: Math.floor(Math.random() * 10),
        location: 'Test Location'
    };

    fetch('/api/tikus/sensor/store', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(testData)
    })
    .then(response => response.json())
    .then(data => {
        alert('✅ Test Data Sent!\n\n' + JSON.stringify(data, null, 2));
        location.reload();
    })
    .catch(error => {
        alert('❌ Error:\n' + error.message);
    });
}
</script>

<style>
    /* Custom styles for sensor cards */
    .border-l-4 {
        transition: all 0.3s ease;
    }
    
    .border-l-4:hover {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
</style>
@endsection