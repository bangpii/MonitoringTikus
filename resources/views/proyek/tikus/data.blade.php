@extends('layouts.tikus')

@section('title', 'Data Sensor Monitoring Tikus')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">Data Sensor Monitoring</h1>
            <p class="text-gray-600 mt-2">Semua data terbaru dari setiap device ESP32.</p>
        </div>
        <a href="{{ route('tikus.index') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-xl">Kembali ke Dashboard</a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-purple-600 text-white">
                <tr>
                    <th class="px-4 py-3">Device ID</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Getaran</th>
                    <th class="px-4 py-3">Suara</th>
                    <th class="px-4 py-3">Speaker</th>
                    <th class="px-4 py-3">Tikus</th>
                    <th class="px-4 py-3">Terakhir Update</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($sensors as $sensor)
                    <tr>
                        <td class="px-4 py-3">{{ $sensor->device_id }}</td>
                        <td class="px-4 py-3">{{ $sensor->location ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $sensor->vibration_status ? '⚠️ Ya' : '✅ Tidak' }}</td>
                        <td class="px-4 py-3">{{ $sensor->sound_status ? '🔊 Ya' : '🔇 Tidak' }}</td>
                        <td class="px-4 py-3">{{ isset($sensor->speaker_status) && $sensor->speaker_status ? '🔈 Aktif' : '🔇 Tidak' }}</td>
                        <td class="px-4 py-3">{{ $sensor->rat_count }}</td>
                        <td class="px-4 py-3">{{ $sensor->updated_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data sensor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection