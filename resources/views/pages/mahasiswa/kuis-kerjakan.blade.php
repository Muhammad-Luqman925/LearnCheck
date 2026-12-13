@extends('layouts.mahasiswa')
@section('title', 'Ruang Ujian Modern Glass — ' . ($quiz->title ?? 'LearnCheck'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 sm:py-6 space-y-5">
    {{-- Floating Glass HUD (Timer, Progress, Topic, Identity, Theme Switch) --}}
    @include('partials.mahasiswa.kerjakan-sidebar')

    {{-- Interactive 4-Tier Modern Glass Question Workspace --}}
    @include('partials.mahasiswa.kerjakan-question')
</div>
@endsection
