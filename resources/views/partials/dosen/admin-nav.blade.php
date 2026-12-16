{{-- Menu Khusus Administrator (Sistem & Trafik Web, Tanpa Penilaian Akademik) --}}
<div class="space-y-1">
    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Sistem &amp; Monitoring</p>
    <a href="{{ route('dosen.traffic.index') }}"
       class="lc-nav-item {{ request()->routeIs('dosen.traffic.*') ? 'is-active' : '' }}">
        <span class="lc-nav-icon">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
        </span>
        <span class="flex-1">Analisis Trafik</span>
        @if ($liveSessionsCount > 0)
            <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-emerald-500/15 text-emerald-500">{{ $liveSessionsCount }} Live</span>
        @endif
    </a>
    <a href="{{ route('dosen.system.index') }}"
       class="lc-nav-item {{ request()->routeIs('dosen.system.*') ? 'is-active' : '' }}">
        <span class="lc-nav-icon">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </span>
        <span>Pengaturan Sistem</span>
    </a>
</div>

<div class="space-y-1">
    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Manajemen Pengguna</p>
    <a href="{{ route('dosen.users.index') }}"
       class="lc-nav-item {{ request()->routeIs('dosen.users.*') ? 'is-active' : '' }}">
        <span class="lc-nav-icon">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </span>
        <span>Kelola Dosen &amp; Admin</span>
    </a>
    <a href="{{ route('dosen.mahasiswa.index') }}"
       class="lc-nav-item {{ request()->routeIs('dosen.mahasiswa.*') ? 'is-active' : '' }}">
        <span class="lc-nav-icon">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
            </svg>
        </span>
        <span>Mahasiswa / Siswa</span>
    </a>
</div>

<div class="space-y-1">
    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider lc-text-muted mb-1.5">Master Data</p>
    <a href="{{ route('dosen.majors.index') }}"
       class="lc-nav-item {{ request()->routeIs('dosen.majors.*') ? 'is-active' : '' }}">
        <span class="lc-nav-icon">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </span>
        <span>Jurusan</span>
    </a>
    <a href="{{ route('dosen.classes.index') }}"
       class="lc-nav-item {{ request()->routeIs('dosen.classes.*') ? 'is-active' : '' }}">
        <span class="lc-nav-icon">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
        </span>
        <span>Kelas</span>
    </a>
</div>
