<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'ip_address',
        'url',
        'method',
        'user_agent',
        'referer',
        'country',
        'device_type',
        'status_code',
        'is_suspicious',
        'suspicious_reason',
    ];

    protected $casts = [
        'is_suspicious' => 'boolean',
    ];
}
