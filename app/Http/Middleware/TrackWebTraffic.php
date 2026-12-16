<?php

namespace App\Http\Middleware;

use App\Models\TrafficLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackWebTraffic
{
    private static ?bool $tableExists = null;

    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);
        $response = $next($request);

        if ($this->shouldSkip($request)) {
            return $response;
        }

        try {
            if (self::$tableExists === null) {
                self::$tableExists = Schema::hasTable('traffic_logs');
            }

            if (! self::$tableExists) {
                return $response;
            }

            $user = Auth::user();
            $role = $user?->role ?? 'guest';
            $elapsedMs = (int) max(1, round((microtime(true) - $start) * 1000));
            $path = '/' . ltrim($request->path(), '/');
            if (strlen($path) > 255) {
                $path = substr($path, 0, 255);
            }

            TrafficLog::create([
                'user_id' => $user?->id,
                'role' => $role,
                'method' => strtoupper($request->method()),
                'path' => $path,
                'route_name' => $request->route()?->getName(),
                'status_code' => $response->getStatusCode(),
                'response_time_ms' => $elapsedMs,
                'device_type' => $this->detectDevice($request->userAgent()),
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Jangan sampai pencatatan trafik mengganggu request utama
        }

        return $response;
    }

    private function shouldSkip(Request $request): bool
    {
        $path = ltrim($request->path(), '/');

        foreach (['build/', 'images/', 'storage/', 'vendor/', 'favicon.ico', 'robots.txt', 'up', '_ignition/'] as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return false;
    }

    private function detectDevice(?string $userAgent): string
    {
        $ua = strtolower((string) $userAgent);
        if ($ua === '') {
            return 'desktop';
        }

        if (str_contains($ua, 'bot') || str_contains($ua, 'crawl') || str_contains($ua, 'spider')) {
            return 'bot';
        }

        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'tablet';
        }

        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }

        return 'desktop';
    }
}
