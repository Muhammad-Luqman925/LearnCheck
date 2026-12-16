@extends('layouts.dosen', [
    'title' => 'Pengaturan Sistem',
    'header' => 'Pengaturan & Utilitas Sistem',
    'breadcrumbs' => [
        ['label' => 'Administrasi'],
        ['label' => 'Pengaturan Sistem'],
    ],
])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Lingkungan & Info Aplikasi --}}
    <div class="bento-card p-6 space-y-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-flame-500">Informasi Server</p>
            <h2 class="text-lg font-extrabold lc-text-primary mt-0.5">Lingkungan Aplikasi</h2>
        </div>

        <dl class="divide-y lc-border text-sm">
            <div class="py-2.5 flex justify-between">
                <dt class="lc-text-secondary">Environment</dt>
                <dd class="font-mono font-bold lc-text-primary">{{ strtoupper($envInfo['app_env']) }}</dd>
            </div>
            <div class="py-2.5 flex justify-between">
                <dt class="lc-text-secondary">Debug Mode</dt>
                <dd class="font-mono font-semibold {{ $envInfo['app_debug'] ? 'text-amber-500' : 'text-emerald-500' }}">
                    {{ $envInfo['app_debug'] ? 'ON' : 'OFF' }}
                </dd>
            </div>
            <div class="py-2.5 flex justify-between">
                <dt class="lc-text-secondary">PHP Version</dt>
                <dd class="font-mono font-semibold lc-text-primary">{{ $envInfo['php_version'] }}</dd>
            </div>
            <div class="py-2.5 flex justify-between">
                <dt class="lc-text-secondary">Laravel</dt>
                <dd class="font-mono font-semibold lc-text-primary">{{ $envInfo['laravel_version'] }}</dd>
            </div>
            <div class="py-2.5 flex justify-between">
                <dt class="lc-text-secondary">Database / Cache</dt>
                <dd class="font-mono font-semibold lc-text-primary">{{ $envInfo['db_connection'] }} / {{ $envInfo['cache_store'] }}</dd>
            </div>
        </dl>
    </div>

    {{-- Ringkasan Entitas --}}
    <div class="bento-card p-6 space-y-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-flame-500">Basis Data</p>
            <h2 class="text-lg font-extrabold lc-text-primary mt-0.5">Ringkasan Data Sistem</h2>
        </div>

        <div class="grid grid-cols-2 gap-3 text-sm">
            <div class="bento-elevated p-3.5 rounded-xl">
                <p class="text-xs lc-text-muted">Admin / Dosen</p>
                <p class="text-xl font-extrabold lc-text-primary mt-0.5">{{ $stats['admins'] }} / {{ $stats['dosens'] }}</p>
            </div>
            <div class="bento-elevated p-3.5 rounded-xl">
                <p class="text-xs lc-text-muted">Mahasiswa</p>
                <p class="text-xl font-extrabold lc-text-primary mt-0.5">{{ $stats['students'] }}</p>
            </div>
            <div class="bento-elevated p-3.5 rounded-xl">
                <p class="text-xs lc-text-muted">Topik / Soal</p>
                <p class="text-xl font-extrabold lc-text-primary mt-0.5">{{ $stats['topics'] }} / {{ $stats['questions'] }}</p>
            </div>
            <div class="bento-elevated p-3.5 rounded-xl">
                <p class="text-xs lc-text-muted">Kuis / Sesi</p>
                <p class="text-xl font-extrabold lc-text-primary mt-0.5">{{ $stats['quizzes'] }} / {{ $stats['sessions_total'] }}</p>
            </div>
        </div>
    </div>

    {{-- Aksi Pemeliharaan --}}
    <div class="bento-card p-6 space-y-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-flame-500">Pemeliharaan</p>
            <h2 class="text-lg font-extrabold lc-text-primary mt-0.5">Utilitas Admin</h2>
            <p class="text-xs lc-text-secondary mt-0.5">Kelola cache dan data simulasi sistem.</p>
        </div>

        <div class="space-y-3 pt-1">
            <form method="POST" action="{{ route('dosen.system.clear-cache') }}">
                @csrf
                <button type="submit" class="lc-btn-secondary w-full justify-center">
                    Bersihkan Cache Aplikasi
                </button>
            </form>

            @if (! app()->environment('production'))
                <form method="POST" action="{{ route('dosen.standings.seed-dummy', [], false) }}"
                      onsubmit="return confirm('Generate data dummy Optika (5 kuis, 50 peserta, hasil 4-tier variatif)? Data asli Anda tetap aman.')">
                    @csrf
                    <button type="submit" class="lc-btn-primary w-full justify-center">
                        Isi Data Dummy Optika
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
