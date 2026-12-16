<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrafficLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'role',
        'method',
        'path',
        'route_name',
        'status_code',
        'response_time_ms',
        'device_type',
        'ip_address',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
