@extends('layouts.mahasiswa')

@section('content')
<div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-6 px-6 py-10">

    {{-- 🧍 SIDEBAR (profil + timer + info topik) --}}
    <div class="md:col-span-1">
        @include('partials.mahasiswa.kerjakan-sidebar')
    </div>

    {{-- 📖 KONTEN SOAL --}}
    <div class="md:col-span-3 w-full">
        @include('partials.mahasiswa.kerjakan-question')
    </div>

</div>
@endsection
