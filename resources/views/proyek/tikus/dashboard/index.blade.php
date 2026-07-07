@extends('layouts.tikus')

@section('title', 'Dashboard Monitoring Tikus')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">Dashboard Monitoring</h1>
            <p class="text-gray-600 mt-2">Halo, {{ $tikusUser->name }}. Akses role: <strong>{{ strtoupper($tikusUser->role) }}</strong></p>
        </div>
        <form method="POST" action="{{ route('tikus.logout') }}">
            @csrf
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl">Keluar</button>
        </form>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
            <h2 class="text-sm font-semibold text-gray-500 uppercase mb-2">Perangkat Terkini</h2>
            <p class="text-3xl font-bold text-gray-900">{{ $sensors->count() }}</p>
            <p class="text-sm text-gray-500 mt-2">Jumlah device unik</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <h2 class="text-sm font-semibold text-gray-500 uppercase mb-2">Tikus Terakhir</h2>
            <p class="text-3xl font-bold text-gray-900">{{ $latestSensor->rat_count ?? 0 }}</p>
            <p class="text-sm text-gray-500 mt-2">Nilai rat count terbaru</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <h2 class="text-sm font-semibold text-gray-500 uppercase mb-2">Status Online</h2>
            <p class="text-3xl font-bold text-gray-900">{{ $onlineCount }}</p>
            <p class="text-sm text-gray-500 mt-2">Device online dalam 5 menit</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
            <h2 class="text-sm font-semibold text-gray-500 uppercase mb-2">Status Offline</h2>
            <p class="text-3xl font-bold text-gray-900">{{ $offlineCount }}</p>
            <p class="text-sm text-gray-500 mt-2">Device idle/offline</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Trend Data Tikus</h3>
            <div class="h-72" id="chart-rodent"></div>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Deteksi Terbaru</h3>
            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-500">Getaran</p>
                    <p class="text-3xl font-bold text-{{ $latestSensor && $latestSensor->vibration_status ? 'red' : 'green' }}-600">{{ $latestSensor && $latestSensor->vibration_status ? 'TERDETEKSI' : 'NORMAL' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-500">Suara</p>
                    <p class="text-3xl font-bold text-{{ $latestSensor && $latestSensor->sound_status ? 'orange' : 'green' }}-600">{{ $latestSensor && $latestSensor->sound_status ? 'TERDETEKSI' : 'NORMAL' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-500">Speaker</p>
                    <p class="text-3xl font-bold text-{{ isset($latestSensor->speaker_status) && $latestSensor->speaker_status ? 'purple' : 'gray' }}-600">{{ isset($latestSensor->speaker_status) && $latestSensor->speaker_status ? 'AKTIF' : 'TIDAK AKTIF' }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Rekomendasi</h3>
            <div class="space-y-3">
                <div class="p-4 rounded-xl bg-{{ $recommendationColor }}-50 border border-{{ $recommendationColor }}-200">
                    <p class="text-sm text-{{ $recommendationColor }}-700">{{ $recommendationText }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Tabel Data Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-purple-600 text-white">
                    <tr>
                        <th class="px-4 py-3">Device ID</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Getaran</th>
                        <th class="px-4 py-3">Suara</th>
                        <th class="px-4 py-3">Speaker</th>
                        <th class="px-4 py-3">Tikus</th>
                        <th class="px-4 py-3">Update</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($sensors as $sensor)
                        <tr>
                            <td class="px-4 py-3">{{ $sensor->device_id }}</td>
                            <td class="px-4 py-3">{{ $sensor->location ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $sensor->vibration_status ? '⚠️ Ya' : '✅ Tidak' }}</td>
                            <td class="px-4 py-3">{{ $sensor->sound_status ? '🔊 Ya' : '🔇 Tidak' }}</td>
                            <td class="px-4 py-3">{{ isset($sensor->speaker_status) && $sensor->speaker_status ? '🔈 Aktif' : '🔇 Tidak' }}</td>
                            <td class="px-4 py-3">{{ $sensor->rat_count }}</td>
                            <td class="px-4 py-3">{{ $sensor->updated_at->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $sensor->updated_at->diffInMinutes() < 5 ? 'Online' : ($sensor->updated_at->diffInMinutes() < 15 ? 'Idle' : 'Offline') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const options = {
            chart: {
                type: 'line',
                height: 320,
                toolbar: { show: false }
            },
            series: [{
                name: 'Jumlah Tikus',
                data: {!! json_encode($chartData['counts']) !!}
            }],
            xaxis: {
                categories: {!! json_encode($chartData['labels']) !!}
            },
            colors: ['#7c3aed'],
            stroke: { curve: 'smooth' },
            markers: { size: 4 },
            grid: { strokeDashArray: 4 }
        };

        new ApexCharts(document.querySelector('#chart-rodent'), options).render();
    });
</script>
@endsection