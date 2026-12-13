@extends('layouts.mahasiswa')
@section('title', 'Katalog Kuis Adaptif — LearnCheck')

@section('content')
<div class="space-y-6">
    <div class="bento-contrast p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-flame-500/20 text-flame-300 border border-flame-400/25">
                Ruang Evaluasi Modern Glass
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Katalog Kuis Diagnostik Adaptif</h1>
            <p class="text-sm text-stone-300 leading-relaxed">
                Pilih kuis yang ditugaskan oleh dosen/guru Anda. Saat dimulai, antarmuka otomatis beralih ke mode fokus <strong>Fullscreen Modern Glass</strong> dengan Exam Guard aktif.
            </p>
        </div>
        <a href="{{ route('mahasiswa.standings') }}" class="lc-btn-primary shrink-0">
            <span>🏆 Lihat Overall Standing</span>
        </a>
    </div>

    @include('partials.mahasiswa.kuis-table')
</div>
@endsection
