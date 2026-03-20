<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'address',
        'service_id', 'desired_date', 'message', 'status',
    ];

    protected function casts(): array
    {
        return [
            'desired_date' => 'date',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
