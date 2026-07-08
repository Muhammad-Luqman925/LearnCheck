<x-filament-panels::page>
    {{-- 🧾 Informasi Mahasiswa --}}
    @include('filament.resources.quiz-session-resource.pages.partials.info-mahasiswa')

    {{-- 📊 Visualisasi Chart --}}
    @include('filament.resources.quiz-session-resource.pages.partials.chart-visual')

    {{-- 📊 Visualisasi Chart --}}
    @include('filament.resources.quiz-session-resource.pages.partials.keputusan-sistem')

    {{-- 📊 Rangkuman Skor Akumulasi Per Topik --}}
    @include('filament.resources.quiz-session-resource.pages.partials.skor-akumulasi-topik')

    {{-- 📘 Ringkasan Per Materi --}}
    @include('filament.resources.quiz-session-resource.pages.partials.ringkasan-materi')

    {{-- 🧠 Detail Jawaban --}}
    @include('filament.resources.quiz-session-resource.pages.partials.detail-jawaban')
</x-filament-panels::page>