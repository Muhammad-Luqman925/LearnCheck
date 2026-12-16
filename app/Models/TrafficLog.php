<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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

    public static function ensureTableExists(): bool
    {
        try {
            if (Schema::hasTable('traffic_logs')) {
                return true;
            }

            Schema::create('traffic_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('role', 20)->default('guest')->index();
                $table->string('method', 10)->default('GET');
                $table->string('path', 255)->index();
                $table->string('route_name', 120)->nullable();
                $table->unsignedSmallInteger('status_code')->default(200);
                $table->unsignedInteger('response_time_ms')->default(0);
                $table->string('device_type', 20)->default('desktop');
                $table->string('ip_address', 45)->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
            });

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
