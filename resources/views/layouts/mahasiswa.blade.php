<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Mahasiswa' }}</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/png">

    {{-- 🔗 Asset utama --}}
    @vite(['resources/css/app.css', 
    'resources/js/app.js',
    
    ])
    <script src="//unpkg.com/alpinejs" defer></script>

    @if (request()->routeIs('mahasiswa.kuis.soal'))
    {{-- ===========================================
        🔒 Proteksi Navigasi Saat Kuis Berlangsung
    ============================================ --}}
    <style>
        header a, footer a, nav a, button.logout {
            pointer-events: none !important;
            cursor: not-allowed !important;
            opacity: 0.5 !important;
            filter: grayscale(100%);
            transition: all 0.2s ease-in-out;
        }
        header a:hover::after, footer a:hover::after, nav a:hover::after {
            content: '🚫 Navigasi dikunci selama kuis berlangsung';
            position: absolute;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            white-space: nowrap;
            z-index: 50;
        }
    </style>

    {{-- 🧩 SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- 🧠 Variabel Global dari Blade ke JS --}}
    <script>
        window.quizSessionId = "{{ $session->id ?? '' }}";
        window.quizQuestionId = "{{ $question->id ?? '' }}";
        window.quizFinishUrl = "{{ route('mahasiswa.kuis.selesai', $session->id ?? 0) }}";
    </script>

    {{-- 🧩 Load Script Gabungan Proteksi + AutoSave --}}
    @vite([
        'resources/js/mahasiswa-quiz-protection.js',
        'resources/js/quiz-forceclose.js'
    ])
@endif

</head>

<body class="bg-[#E9F3F4] text-gray-800 min-h-screen flex flex-col">

    {{-- Header Mahasiswa --}}
    @include('partials.mahasiswa.header')

    {{-- Konten Utama --}}
    <main class="flex-grow py-10">
        @yield('content')
    </main>

    {{-- Footer Mahasiswa --}}
    @include('partials.mahasiswa.footer')

</body>
</html>
