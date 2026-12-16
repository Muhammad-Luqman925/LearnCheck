<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\QuizSession;
use App\Models\TrafficLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TrafficAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->query('range', '7d');
        if (! in_array($range, ['24h', '7d', '30d'], true)) {
            $range = '7d';
        }

        $roleFilter = $request->query('role', 'all');
        if (! in_array($roleFilter, ['all', 'guest', 'mahasiswa', 'dosen', 'admin'], true)) {
            $roleFilter = 'all';
        }

        $since = match ($range) {
            '24h' => now()->subHours(24),
            '30d' => now()->subDays(30)->startOfDay(),
            default => now()->subDays(6)->startOfDay(),
        };

        $tableReady = TrafficLog::ensureTableExists();
        $liveQuizSessions = QuizSession::whereNull('finished_at')->count();

        if (! $tableReady) {
            return view('dosen.traffic.index', [
                'range' => $range,
                'roleFilter' => $roleFilter,
                'totalHits' => 0,
                'uniqueVisitors' => 0,
                'avgResponseMs' => 0.0,
                'errorHits' => 0,
                'errorRate' => 0.0,
                'liveQuizSessions' => $liveQuizSessions,
                'timelineLabels' => [],
                'timelineSeries' => [],
                'roleBreakdown' => ['Guest' => 0, 'Mahasiswa' => 0, 'Dosen' => 0, 'Admin' => 0],
                'deviceBreakdown' => ['Desktop' => 0, 'Mobile' => 0, 'Tablet' => 0, 'Bot' => 0],
                'topPages' => collect(),
                'recentLogs' => collect(),
                'tableMissing' => true,
            ]);
        }

        $baseQuery = TrafficLog::query()
            ->where('created_at', '>=', $since)
            ->when($roleFilter !== 'all', fn ($q) => $q->where('role', $roleFilter));

        $totalHits = (clone $baseQuery)->count();
        $uniqueVisitors = (clone $baseQuery)
            ->selectRaw("COUNT(DISTINCT COALESCE(CAST(user_id AS CHAR), ip_address)) as agg")
            ->value('agg') ?? 0;
        $avgResponseMs = round((float) ((clone $baseQuery)->avg('response_time_ms') ?? 0), 1);
        $errorHits = (clone $baseQuery)->where('status_code', '>=', 400)->count();
        $errorRate = $totalHits > 0 ? round(($errorHits / $totalHits) * 100, 1) : 0.0;

        // Time-series chart (DB-agnostic)
        $timestamps = (clone $baseQuery)->pluck('created_at');
        $timelineLabels = [];
        $timelineSeries = [];

        if ($range === '24h') {
            $buckets = [];
            for ($i = 23; $i >= 0; $i--) {
                $slot = now()->subHours($i)->format('Y-m-d H:00');
                $buckets[$slot] = 0;
            }
            foreach ($timestamps as $ts) {
                $key = Carbon::parse($ts)->format('Y-m-d H:00');
                if (array_key_exists($key, $buckets)) {
                    $buckets[$key]++;
                }
            }
            foreach ($buckets as $slot => $count) {
                $timelineLabels[] = Carbon::createFromFormat('Y-m-d H:i', $slot)->format('H:i');
                $timelineSeries[] = $count;
            }
        } else {
            $days = $range === '30d' ? 29 : 6;
            $buckets = [];
            for ($i = $days; $i >= 0; $i--) {
                $slot = now()->subDays($i)->format('Y-m-d');
                $buckets[$slot] = 0;
            }
            foreach ($timestamps as $ts) {
                $key = Carbon::parse($ts)->format('Y-m-d');
                if (array_key_exists($key, $buckets)) {
                    $buckets[$key]++;
                }
            }
            foreach ($buckets as $slot => $count) {
                $timelineLabels[] = Carbon::createFromFormat('Y-m-d', $slot)->format('d M');
                $timelineSeries[] = $count;
            }
        }

        // Breakdown per Role
        $roleRows = (clone $baseQuery)
            ->select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role');

        $roleBreakdown = [
            'Guest' => (int) ($roleRows['guest'] ?? 0),
            'Mahasiswa' => (int) ($roleRows['mahasiswa'] ?? 0),
            'Dosen' => (int) ($roleRows['dosen'] ?? 0),
            'Admin' => (int) ($roleRows['admin'] ?? 0),
        ];

        // Breakdown Perangkat
        $deviceRows = (clone $baseQuery)
            ->select('device_type', DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->pluck('total', 'device_type');

        $deviceBreakdown = [
            'Desktop' => (int) ($deviceRows['desktop'] ?? 0),
            'Mobile' => (int) ($deviceRows['mobile'] ?? 0),
            'Tablet' => (int) ($deviceRows['tablet'] ?? 0),
            'Bot' => (int) ($deviceRows['bot'] ?? 0),
        ];

        // Top 10 Halaman Terpopuler
        $topPages = (clone $baseQuery)
            ->select([
                'path',
                DB::raw('COUNT(*) as hits'),
                DB::raw('AVG(response_time_ms) as avg_ms'),
                DB::raw('SUM(CASE WHEN status_code >= 400 THEN 1 ELSE 0 END) as errors'),
            ])
            ->groupBy('path')
            ->orderByDesc('hits')
            ->limit(10)
            ->get();

        // Log Aktivitas Terbaru
        $recentLogs = (clone $baseQuery)
            ->with('user:id,name,email,nim')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        return view('dosen.traffic.index', compact(
            'range',
            'roleFilter',
            'totalHits',
            'uniqueVisitors',
            'avgResponseMs',
            'errorHits',
            'errorRate',
            'liveQuizSessions',
            'timelineLabels',
            'timelineSeries',
            'roleBreakdown',
            'deviceBreakdown',
            'topPages',
            'recentLogs'
        ));
    }

    public function export(Request $request)
    {
        $range = $request->query('range', '7d');
        $since = match ($range) {
            '24h' => now()->subHours(24),
            '30d' => now()->subDays(30)->startOfDay(),
            default => now()->subDays(6)->startOfDay(),
        };

        $logs = TrafficLog::with('user:id,name,email')
            ->where('created_at', '>=', $since)
            ->orderByDesc('created_at')
            ->limit(5000)
            ->get();

        $lines = ['waktu,role,user,method,path,status,response_ms,device,ip'];
        foreach ($logs as $log) {
            $userName = str_replace('"', '""', (string) ($log->user?->name ?? 'Guest'));
            $path = str_replace('"', '""', (string) $log->path);
            $lines[] = sprintf(
                '"%s","%s","%s","%s","%s",%d,%d,"%s","%s"',
                $log->created_at?->format('Y-m-d H:i:s'),
                $log->role,
                $userName,
                $log->method,
                $path,
                $log->status_code,
                $log->response_time_ms,
                $log->device_type,
                $log->ip_address ?? ''
            );
        }

        $filename = 'traffic_logs_' . $range . '_' . now()->format('Ymd_His') . '.csv';

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function prune(Request $request)
    {
        $deleted = TrafficLog::where('created_at', '<', now()->subDays(30))->delete();

        return redirect()->route('dosen.traffic.index')
            ->with('success', "Berhasil membersihkan {$deleted} log trafik yang lebih dari 30 hari.");
    }
}
