<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'LearnCheck' }}</title>
    <meta name="description" content="{{ $meta_description ?? 'Platform Ujian Adaptif Cerdas dan Interaktif' }}">
    <meta name="keywords" content="{{ $meta_keywords ?? 'ujian adaptif, kuis online, e-learning, mahasiswa, dosen' }}">
    @if(request()->is('login') || request()->is('register') || request()->is('admin/*') || request()->is('dashboard/*'))
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
    @endif
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-[#E9F3F4] text-gray-800">

    {{-- Header --}}
    @include('partials.guest.header')

    {{-- Konten utama --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.guest.footer')

</body>
</html>
