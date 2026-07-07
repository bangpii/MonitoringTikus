@extends('layouts.tikus')

@section('title', 'Dashboard Petani')

@section('content')
<div class="space-y-0">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">🌾 Dashboard Petani</h2>
        <p class="text-gray-600 mt-2">Pantau device Anda: <strong>{{ $sensor?->device_id ?? '-' }}</strong></p>
    </div>

    @if(!$sensor)
        <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-6">
            <p class="text-yellow-800 text-lg font-semibold">⚠️ Belum ada data</p>
            <p class="text-yellow-700 mt-2">Device Anda belum mengirim data sensor. Silakan hubungi admin jika masalah berlanjut.</p>
        </div>
    @else
        <div id="pembacaan-device" class="dashboard-section mb-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">📱 Pembacaan Device</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 {{ $sensor->vibration_status ? 'border-red-500' : 'border-green-500' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">GETARAN</p>
                            <h3 class="text-3xl font-bold {{ $sensor->vibration_status ? 'text-red-600' : 'text-green-600' }}">
                                {{ $sensor->vibration_status ? 'TERDETEKSI' : 'NORMAL' }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-2">{{ $sensor->updated_at->format('d-m-Y H:i:s') }}</p>
                        </div>
                        <div class="text-5xl">
                            {{ $sensor->vibration_status ? '⚠️' : '✅' }}
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 {{ $sensor->sound_status ? 'border-orange-500' : 'border-green-500' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">SUARA</p>
                            <h3 class="text-3xl font-bold {{ $sensor->sound_status ? 'text-orange-600' : 'text-green-600' }}">
                                {{ $sensor->sound_status ? 'TERDETEKSI' : 'NORMAL' }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-2">{{ $sensor->updated_at->format('d-m-Y H:i:s') }}</p>
                        </div>
                        <div class="text-5xl">
                            {{ $sensor->sound_status ? '🔊' : '🔇' }}
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 {{ isset($sensor->speaker_status) && $sensor->speaker_status ? 'border-purple-500' : 'border-gray-500' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">SPEAKER</p>
                            <h3 class="text-3xl font-bold {{ isset($sensor->speaker_status) && $sensor->speaker_status ? 'text-purple-600' : 'text-gray-600' }}">
                                {{ isset($sensor->speaker_status) && $sensor->speaker_status ? 'AKTIF' : 'TIDAK AKTIF' }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-2">{{ $sensor->updated_at->format('d-m-Y H:i:s') }}</p>
                        </div>
                        <div class="text-5xl">
                            {{ isset($sensor->speaker_status) && $sensor->speaker_status ? '🔈' : '🔇' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 mt-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-2">JUMLAH TIKUS TERDETEKSI</p>
                        <h2 class="text-6xl font-bold text-blue-600">{{ $sensor->rat_count }}</h2>
                        <p class="text-sm text-gray-500 mt-3">Ekor</p>
                    </div>
                    <div class="text-7xl">🐭</div>
                </div>
            </div>
        </div>

        <div id="grafik-populasi" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">📈 Grafik Populasi Tikus</h3>
            <p class="text-gray-600 text-sm mb-4">Trend populasi tikus dari 30 data terakhir</p>
            <div class="h-80" id="chart-rodent"></div>
        </div>

        <div id="informasi-device" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">ℹ️ Informasi Device</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-600 text-sm font-semibold mb-1">Device ID</p>
                    <p class="text-2xl font-mono text-gray-800">{{ $sensor->device_id }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-600 text-sm font-semibold mb-1">Lokasi</p>
                    <p class="text-2xl font-mono text-gray-800">{{ $sensor->location ?? 'Tidak ditentukan' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-600 text-sm font-semibold mb-1">Terakhir Update</p>
                    <p class="text-lg font-mono text-gray-800">{{ $sensor->updated_at->format('d-m-Y H:i:s') }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-600 text-sm font-semibold mb-1">Status</p>
                    <p class="text-lg font-mono">
                        @if($sensor->updated_at->diffInMinutes() < 5)
                            <span class="text-green-600 font-bold">🟢 Online</span>
                        @elseif($sensor->updated_at->diffInMinutes() < 15)
                            <span class="text-yellow-600 font-bold">🟡 Idle</span>
                        @else
                            <span class="text-red-600 font-bold">🔴 Offline</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div id="rekomendasi" class="dashboard-section mb-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">💡 Rekomendasi Pengendalian Tikus</h3>
            @php
                $ratCount = $sensor->rat_count;
                $recommendation = '';
                $bgColor = '';
                $borderColor = '';
                $textColor = '';
                $icon = '';

                if ($ratCount <= 20) {
                    $recommendation = '✅ Tetap lakukan pemantauan secara berkala. Populasi tikus masih dalam kontrol.';
                    $bgColor = 'bg-green-50';
                    $borderColor = 'border-green-300';
                    $textColor = 'text-green-800';
                    $icon = '🔍';
                } elseif ($ratCount < 100) {
                    $recommendation = '⚠️ Prioritaskan perangkap masal dan pemberian umpan untuk mengurangi populasi tikus.';
                    $bgColor = 'bg-yellow-50';
                    $borderColor = 'border-yellow-300';
                    $textColor = 'text-yellow-800';
                    $icon = '🪤';
                } else {
                    $recommendation = '🚨 Lakukan pengasapan (fumigasi) pada lubang aktif dan aplikasi rodentisida di area terbatas. Hubungi BPP untuk bantuan.';
                    $bgColor = 'bg-red-50';
                    $borderColor = 'border-red-300';
                    $textColor = 'text-red-800';
                    $icon = '💨';
                }
            @endphp

            <div class="{{ $bgColor }} border-2 {{ $borderColor }} rounded-xl p-8">
                <div class="flex items-start space-x-6">
                    <div class="text-6xl flex-shrink-0">{{ $icon }}</div>
                    <div class="flex-1">
                        <p class="text-lg {{ $textColor }} font-semibold mb-4">{{ $recommendation }}</p>

                        <div class="mt-6 p-6 {{ str_replace('50', '100', $bgColor) }} rounded-lg">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-sm {{ $textColor }} font-bold">Tingkat Populasi Tikus</span>
                                <span class="text-sm {{ $textColor }} font-bold">{{ $ratCount }} ekor</span>
                            </div>
                            <div class="w-full bg-gray-300 rounded-full h-3">
                                <div class="h-3 rounded-full {{ $ratCount <= 20 ? 'bg-green-500 w-1/4' : ($ratCount < 100 ? 'bg-yellow-500 w-1/2' : 'bg-red-500 w-full') }}"></div>
                            </div>
                            <div class="flex justify-between text-xs {{ $textColor }} mt-3">
                                <span>0 (Aman)</span>
                                <span>20</span>
                                <span>100 (Kritis)</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <span class="inline-block {{ $ratCount <= 20 ? 'bg-green-200 text-green-800' : ($ratCount < 100 ? 'bg-yellow-200 text-yellow-800' : 'bg-red-200 text-red-800') }} px-4 py-2 rounded-full font-semibold text-sm">
                                @if($ratCount <= 20)
                                    Kategori: RENDAH - Pemantauan Rutin
                                @elseif($ratCount < 100)
                                    Kategori: SEDANG - Perangkap Masal Diperlukan
                                @else
                                    Kategori: TINGGI - Fumigasi Urgent
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
            <p class="text-blue-800 text-sm">🔄 Data diperbarui setiap kali sensor mengirimkan informasi. Refresh halaman untuk melihat update terbaru.</p>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const options = {
            chart: {
                type: 'line',
                height: 320,
                toolbar: { show: false },
                zoom: { enabled: true }
            },
            series: [{
                name: 'Jumlah Tikus',
                data: {!! json_encode($chartData['counts'] ?? []) !!}
            }],
            xaxis: {
                categories: {!! json_encode($chartData['labels'] ?? []) !!},
                title: {
                    text: 'Waktu'
                },
                type: 'category'
            },
            yaxis: {
                title: { text: 'Jumlah Tikus (ekor)' },
                forceNiceScale: true
            },
            colors: ['#3b82f6'],
            stroke: {
                curve: 'smooth',
                width: 3
            },
            markers: {
                size: 5,
                colors: ['#3b82f6'],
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
            }
        };

        if (document.querySelector('#chart-rodent')) {
            new ApexCharts(document.querySelector('#chart-rodent'), options).render();
        }
    });
</script>
@endsection