<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EspSensor extends Model
{
    protected $table = 'esp_sensors';
    
    protected $fillable = [
        'device_id',
        'vibration_status',
        'sound_status',
        'speaker_status',
        'rat_count',
        'location'
    ];

    protected $casts = [
        'vibration_status' => 'boolean',
        'sound_status' => 'boolean',
        'speaker_status' => 'boolean',
        'rat_count' => 'integer',
    ];
}
