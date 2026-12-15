@extends('layouts.app')

@section('title', 'Beranda | LearnCheck - Platform Ujian Adaptif')
@section('meta_description', 'LearnCheck adalah platform e-learning dengan sistem ujian adaptif untuk mahasiswa dan dosen yang pintar dan interaktif.')
@section('meta_keywords', 'learncheck, ujian adaptif, e-learning, kuis online, mahasiswa, platform belajar')

@section('content')
    @include('partials.guest.hero')
    @include('partials.guest.fitur-utama')
@endsection

@push('scripts')
    @vite(['resources/js/three-scenes.js'])
@endpush
