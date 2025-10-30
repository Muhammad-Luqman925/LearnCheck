@extends('layouts.mahasiswa')

@section('content')
<div class="max-w-6xl mx-auto px-6 space-y-4 py-10">
    @include('partials.mahasiswa.kuis-hero')
    @include('partials.mahasiswa.kuis-table')
</div>
@endsection
