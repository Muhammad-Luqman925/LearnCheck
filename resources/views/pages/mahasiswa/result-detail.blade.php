@extends('layouts.mahasiswa')
@section('title', 'Analisis Diagnostik 4-Tier — ' . ($session->quiz->title ?? 'Hasil Kuis'))

@section('content')
<div class="space-y-6">
    @include('partials.mahasiswa.result-summary')
    @include('partials.mahasiswa.result-decision')
    @include('partials.mahasiswa.result-chart')
    @include('partials.mahasiswa.result-topic-summary')
    @include('partials.mahasiswa.result-detail-materi')
    @include('partials.mahasiswa.result-answer-list')
</div>
@endsection
