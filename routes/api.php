<?php

use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/ucapan/{client}', [\App\Http\Controllers\Api\GuestMessageController::class, 'getMessages']);

// ========================
// TIKUS PROJECT - ESP32 Sensor API
// ========================
Route::prefix('tikus/sensor')->group(function () {
    // Store sensor data
    Route::post('/store', [\App\Http\Controllers\Api\TikusSensorController::class, 'store']);

    // Get latest sensor data by device_id
    Route::get('/latest/{device_id}', [\App\Http\Controllers\Api\TikusSensorController::class, 'getLatest']);

    // Get all latest sensors data
    Route::get('/all', [\App\Http\Controllers\Api\TikusSensorController::class, 'getAll']);

    // Get sensor status summary
    Route::get('/status/{device_id}', [\App\Http\Controllers\Api\TikusSensorController::class, 'getStatus']);

    // Get sensor history
    Route::get('/history/{device_id}', [\App\Http\Controllers\Api\TikusSensorController::class, 'getHistory']);

    // Update rat count
    Route::put('/rat-count/{device_id}', [\App\Http\Controllers\Api\TikusSensorController::class, 'updateRatCount']);

    // Reset rat count
    Route::post('/reset-count/{device_id}', [\App\Http\Controllers\Api\TikusSensorController::class, 'resetRatCount']);

    // Update speaker status
    Route::put('/speaker-status/{device_id}', [\App\Http\Controllers\Api\TikusSensorController::class, 'updateSpeakerStatus']);

    // Toggle speaker status
    Route::post('/toggle-speaker/{device_id}', [\App\Http\Controllers\Api\TikusSensorController::class, 'toggleSpeakerStatus']);
});

// ========================
// DINDA PROJECT - Sensor API (ESP32)
// ========================
Route::prefix('dinda/sensor')->group(function () {
    // Store sensor data from ESP32
    Route::post('/store', [\App\Http\Controllers\Api\DindaApiController::class, 'store']);

    // Get latest sensor data by device_id
    Route::get('/latest/{device_id}', [\App\Http\Controllers\Api\DindaApiController::class, 'getLatest']);

    // Get all latest sensors data
    Route::get('/all', [\App\Http\Controllers\Api\DindaApiController::class, 'getAll']);

    // Get sensor status/summary
    Route::get('/status/{device_id}', [\App\Http\Controllers\Api\DindaApiController::class, 'getStatus']);

    // Get sensor history
    Route::get('/history/{device_id}', [\App\Http\Controllers\Api\DindaApiController::class, 'getHistory']);

    // Delete old sensor data (maintenance)
    Route::delete('/delete-old', [\App\Http\Controllers\Api\DindaApiController::class, 'deleteOldData']);
});
