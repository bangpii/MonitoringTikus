@extends('layouts.tikus')

@section('title', 'Dashboard BPP')

@section('content')
<div class="space-y-0">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">📋 Dashboard BPP</h2>
        <p class="text-gray-600 mt-2">Pantau semua device dan review dokumen dari admin.</p>
    </div>

            @if(session('success'))
                <div class="mb-8 bg-green-50 border border-green-200 rounded-xl p-4">
                    <p class="text-green-800">✅ {{ session('success') }}</p>
                </div>
            @endif

            <!-- 1. Daftar Semua Perangkat -->
            <div id="semua-perangkat" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">📋 Daftar Semua Perangkat</h2>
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
                    @forelse($sensors as $sensor)
                        <tr class="hover:bg-purple-50 transition">
                            <td class="px-4 py-3 font-mono text-sm">{{ $sensor->device_id }}</td>
                            <td class="px-4 py-3">{{ $sensor->location ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $sensor->vibration_status ? '⚠️ Ya' : '✅ Tidak' }}</td>
                            <td class="px-4 py-3">{{ $sensor->sound_status ? '🔊 Ya' : '🔇 Tidak' }}</td>
                            <td class="px-4 py-3">{{ isset($sensor->speaker_status) && $sensor->speaker_status ? '🔈 Aktif' : '🔇 Tidak' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold">
                                    {{ $sensor->rat_count }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $sensor->updated_at->format('d-m H:i') }}</td>
                            <td class="px-4 py-3 text-center text-sm">
                                @if($sensor->updated_at->diffInMinutes() < 5)
                                    <span class="text-green-600 font-bold">🟢 Online</span>
                                @elseif($sensor->updated_at->diffInMinutes() < 15)
                                    <span class="text-yellow-600 font-bold">🟡 Idle</span>
                                @else
                                    <span class="text-red-600 font-bold">🔴 Offline</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada device.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Grafik Tikus Semua Perangkat -->
    <div id="grafik-populasi" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📈 Grafik Populasi Tikus (Semua Device)</h2>
        <div class="h-80" id="chart-all-devices"></div>
    </div>

    <!-- 3. Review Dokumen -->
    <div id="review-dokumen" class="dashboard-section bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📝 Review Dokumen dari Admin</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-blue-100">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-gray-700">Nama File</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Deskripsi</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Ukuran</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Diupload Oleh</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-4 py-3 font-mono text-sm">
                                📄 {{ $doc->original_name }}
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $doc->description ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ number_format($doc->file_size / 1024, 2) }} KB</td>
                            <td class="px-4 py-3 text-sm">{{ $doc->uploadedBy->name }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($doc->status === 'pending')
                                    <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">⏳ Menunggu Review</span>
                                @elseif($doc->status === 'diterima')
                                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">✅ Diterima</span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">❌ Ditolak</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm space-x-2">
                                <a 
                                    href="{{ route('tikus.download-document', $doc->id) }}" 
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-3 rounded transition text-xs"
                                >
                                    ⬇️ Download
                                </a>
                                @if($doc->status === 'pending')
                                    <form method="POST" action="{{ route('tikus.update-document-status', $doc->id) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="diterima">
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-3 rounded transition text-xs inline-block">
                                            ✅ Terima
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('tikus.update-document-status', $doc->id) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-3 rounded transition text-xs inline-block">
                                            ❌ Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-block text-gray-500 text-xs py-2 px-3">
                                        (Sudah di-review oleh {{ $doc->reviewedBy?->name ?? '-' }})
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada dokumen untuk direview.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chartSeries = {!! json_encode($chartData['series'] ?? []) !!};
        const chartLabels = {!! json_encode($chartData['labels'] ?? []) !!};

        const options = {
            chart: {
                type: 'line',
                height: 320,
                toolbar: { show: false },
                zoom: { enabled: true }
            },
            series: chartSeries,
            xaxis: {
                categories: chartLabels,
                title: {
                    text: 'Waktu'
                },
                type: 'category'
            },
            yaxis: {
                title: { text: 'Jumlah Tikus (ekor)' },
                forceNiceScale: true
            },
            colors: ['#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#14b8a6'],
            stroke: { 
                curve: 'smooth',
                width: 3
            },
            markers: { 
                size: 5,
                strokeColor: '#fff',
                strokeWidth: 2,
                hover: { size: 7 }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.45,
                    opacityTo: 0.05,
                    stops: [20, 100, 100, 100]
                }
            },
            grid: { 
                strokeDashArray: 4,
                borderColor: '#e5e7eb'
            },
            tooltip: {
                theme: 'light',
                x: { show: true }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'left'
            }
        };

        if (document.querySelector('#chart-all-devices') && chartSeries.length > 0) {
            new ApexCharts(document.querySelector('#chart-all-devices'), options).render();
        }
    });
</script>
@endsection