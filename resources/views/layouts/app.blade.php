<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $title ?? 'LearnCheck — Kuis Fisika Adaptif 4-Tier')</title>
    <meta name="description" content="@yield('meta_description', $meta_description ?? 'Platform Ujian Diagnostik Fisika Adaptif 4-Tier Cerdas dan Interaktif')">
    <meta name="keywords" content="@yield('meta_keywords', $meta_keywords ?? 'ujian adaptif, 4-tier diagnostic, kuis fisika, learncheck, mahasiswa, dosen')">
    @if(request()->is('login') || request()->is('register') || request()->is('admin/*') || request()->is('dashboard/*'))
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
    @endif
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" media="print" onload="this.media='all'" />
    @include('partials.shared.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lc-canvas min-h-screen flex flex-col antialiased selection:bg-flame-500 selection:text-white">

    {{-- Floating Glass Navbar --}}
    @include('partials.guest.header')

    {{-- Main Content --}}
    <main class="flex-1 pt-24">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.guest.footer')

    @stack('scripts')
</body>
</html>
