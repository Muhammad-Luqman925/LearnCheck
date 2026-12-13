<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel Dosen' }} — LearnCheck</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex">
    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" style="display:none;"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-200">
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200">
            <a href="{{ route('dosen.dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="h-8 w-8">
                <div>
                    <div class="font-bold text-slate-900 leading-tight">LearnCheck</div>
                    <div class="text-[11px] font-medium text-[#2A8E9E]">Panel Dosen</div>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600 p-1">✕</button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-sm">
            <div>
                <a href="{{ route('dosen.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.dashboard') ? 'bg-[#2A8E9E] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' }}">
                    <span>📊</span><span>Dashboard</span>
                </a>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Bank Soal</p>
                <div class="space-y-1">
                    <a href="{{ route('dosen.topics.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.topics.*') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>📚</span><span>Daftar Topik</span></span>
                    </a>
                    <a href="{{ route('dosen.questions.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.questions.index', 'dosen.questions.create', 'dosen.questions.edit') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>❓</span><span>Kumpulan Soal</span></span>
                    </a>
                    <a href="{{ route('dosen.questions.import') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.questions.import*') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>📥</span><span>Import Soal Excel</span></span>
                    </a>
                    <a href="{{ route('dosen.quizzes.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.quizzes.*') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>📝</span><span>Daftar Kuis</span></span>
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Hasil & Evaluasi</p>
                <div class="space-y-1">
                    <a href="{{ route('dosen.quiz-sessions.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.quiz-sessions.*') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>📋</span><span>Hasil Kuis Mahasiswa</span></span>
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Manajemen & Master</p>
                <div class="space-y-1">
                    <a href="{{ route('dosen.mahasiswa.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.mahasiswa.*') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>🎓</span><span>Mahasiswa</span></span>
                    </a>
                    <a href="{{ route('dosen.majors.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.majors.*') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>🏫</span><span>Jurusan</span></span>
                    </a>
                    <a href="{{ route('dosen.classes.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dosen.classes.*') ? 'bg-[#2A8E9E] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <span class="flex items-center gap-3"><span>🏷️</span><span>Kelas</span></span>
                    </a>
                </div>
            </div>
        </nav>

        <div class="p-4 border-t border-slate-200 bg-slate-50/70">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ auth()->user()?->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ ucfirst(auth()->user()?->role ?? 'dosen') }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('dosen.logout', [], false) }}">
                @csrf
                <button type="submit"
                        class="w-full py-2 px-3 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">☰</button>
                <h1 class="text-lg font-bold text-slate-900">{{ $header ?? ($title ?? 'Dashboard') }}</h1>
            </div>
            <div class="text-xs text-slate-500 hidden sm:block">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
