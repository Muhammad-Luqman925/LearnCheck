@extends('layouts.mahasiswa')

@section('content')
<div class="max-w-6xl mx-auto px-6 space-y-4 py-10">
    {{-- Judul halaman --}}
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>

    {{-- Greeting section --}}
    @include('partials.mahasiswa.greeting',['user' => $user])

    {{-- Statistik --}}
    @include('partials.mahasiswa.stats', [
    'totalKuis' => $totalQuiz,
    'totalMateri' => $totalMateri,
    'lastQuizDate' => $lastQuizDate,
])


    {{-- Riwayat Kuis --}}
    @include('partials.mahasiswa.summary-history',['summaryHistory' => $summaryHistory])
</div>
@endsection
