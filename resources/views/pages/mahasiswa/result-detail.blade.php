@extends('layouts.mahasiswa')

@section('content')

@include('partials.mahasiswa.result-summary')
@include('partials.mahasiswa.result-chart')
@include('partials.mahasiswa.result-decision')
@include('partials.mahasiswa.result-topic-summary')
@include('partials.mahasiswa.result-detail-materi')
@include('partials.mahasiswa.result-answer-list')
@endsection
