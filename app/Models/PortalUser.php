<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class PortalUser extends Model
{
    use Notifiable;

    protected $table = 'portal_users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'device_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
