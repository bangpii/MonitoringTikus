<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EspSensor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TikusSensorController extends Controller
{
    /**
     * Store sensor data from ESP32
     * POST /api/tikus/sensor/store
     *
     * Body JSON:
     * {
     *   "device_id": "ESP32_001",
     *   "vibration_status": true,
     *   "sound_status": false,
     *   "speaker_status": true,
     *   "rat_count": 5,
     *   "location": "Ruang Utama"
     * }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_id' => 'required|string|max:50',
            'vibration_status' => 'required|boolean',
            'sound_status' => 'required|boolean',
            'speaker_status' => 'nullable|boolean',
            'rat_count' => 'required|integer|min:0',
            'location' => 'nullable|string|max:100',
        ]);

        try {
            // Set default for speaker_status if not provided
            if (!isset($validated['speaker_status'])) {
                $validated['speaker_status'] = false;
            }

            $sensor = EspSensor::create($validated);
            $sensor = EspSensor::find($sensor->id); // reload fresh record from DB

            return response()->json([
                'status' => 'success',
                'message' => 'Data sensor berhasil disimpan',
                'data' => $sensor,
                'timestamp' => now()->toIso8601String()
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Tikus Sensor Store Error: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data sensor: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get latest sensor data by device_id
     * GET /api/tikus/sensor/latest/{device_id}
     */
    public function getLatest(string $deviceId): JsonResponse
    {
        $sensor = EspSensor::where('device_id', $deviceId)
            ->latest()
            ->first();

        if (!$sensor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data sensor tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $sensor,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Get all latest sensors data (grouped by device_id)
     * GET /api/tikus/sensor/all
     */
    public function getAll(): JsonResponse
    {
        $sensors = EspSensor::latest('updated_at')
            ->groupBy('device_id')
            ->selectRaw('device_id, MAX(id) as id, MAX(updated_at) as updated_at')
            ->get()
            ->map(function($record) {
                return EspSensor::find($record->id);
            })
            ->values();

        return response()->json([
            'status' => 'success',
            'total' => count($sensors),
            'data' => $sensors,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Get sensor history for a specific device
     * GET /api/tikus/sensor/history/{device_id}?limit=10&page=1
     */
    public function getHistory(string $deviceId, Request $request): JsonResponse
    {
        $limit = $request->query('limit', 10);
        $page = $request->query('page', 1);

        $sensors = EspSensor::where('device_id', $deviceId)
            ->latest()
            ->paginate($limit, ['*'], 'page', $page);

        return response()->json([
            'status' => 'success',
            'total' => $sensors->total(),
            'per_page' => $sensors->perPage(),
            'current_page' => $sensors->currentPage(),
            'last_page' => $sensors->lastPage(),
            'data' => $sensors->items(),
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Get sensor status summary
     * GET /api/tikus/sensor/status/{device_id}
     */
    public function getStatus(string $deviceId): JsonResponse
    {
        $sensor = EspSensor::where('device_id', $deviceId)
            ->latest()
            ->first();

        if (!$sensor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'device_id' => $deviceId,
            'vibration_detected' => $sensor->vibration_status,
            'sound_detected' => $sensor->sound_status,
            'rat_count' => $sensor->rat_count,
            'location' => $sensor->location,
            'last_updated' => $sensor->updated_at->diffForHumans(),
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Update rat count
     * PUT /api/tikus/sensor/rat-count/{device_id}
     *
     * Body JSON:
     * {
     *   "rat_count": 10
     * }
     */
    public function updateRatCount(string $deviceId, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'rat_count' => 'required|integer|min:0'
        ]);

        $sensor = EspSensor::where('device_id', $deviceId)
            ->latest()
            ->first();

        if (!$sensor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device tidak ditemukan'
            ], 404);
        }

        $sensor->rat_count = $validated['rat_count'];
        $sensor->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Rat count berhasil diupdate',
            'data' => $sensor,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Reset rat count to 0
     * POST /api/tikus/sensor/reset-count/{device_id}
     */
    public function resetRatCount(string $deviceId): JsonResponse
    {
        $sensor = EspSensor::where('device_id', $deviceId)
            ->latest()
            ->first();

        if (!$sensor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device tidak ditemukan'
            ], 404);
        }

        $sensor->rat_count = 0;
        $sensor->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Rat count berhasil direset',
            'data' => $sensor,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Update speaker status
     * PUT /api/tikus/sensor/speaker-status/{device_id}
     *
     * Body JSON:
     * {
     *   "speaker_status": true
     * }
     */
    public function updateSpeakerStatus(string $deviceId, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'speaker_status' => 'required|boolean'
        ]);

        $sensor = EspSensor::where('device_id', $deviceId)
            ->latest()
            ->first();

        if (!$sensor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device tidak ditemukan'
            ], 404);
        }

        $sensor->speaker_status = $validated['speaker_status'];
        $sensor->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Speaker status berhasil diupdate',
            'speaker_status' => $sensor->speaker_status,
            'data' => $sensor,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Toggle speaker status (aktif/tidak aktif)
     * POST /api/tikus/sensor/toggle-speaker/{device_id}
     */
    public function toggleSpeakerStatus(string $deviceId): JsonResponse
    {
        $sensor = EspSensor::where('device_id', $deviceId)
            ->latest()
            ->first();

        if (!$sensor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device tidak ditemukan'
            ], 404);
        }

        $sensor->speaker_status = !$sensor->speaker_status;
        $sensor->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Speaker status berhasil ditoggle',
            'speaker_status' => $sensor->speaker_status,
            'speaker_mode' => $sensor->speaker_status ? 'AKTIF' : 'TIDAK AKTIF',
            'data' => $sensor,
            'timestamp' => now()->toIso8601String()
        ]);
    }
}
