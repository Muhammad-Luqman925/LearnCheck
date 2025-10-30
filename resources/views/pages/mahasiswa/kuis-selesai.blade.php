@extends('layouts.mahasiswa')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white shadow-lg rounded-2xl p-8">

    {{-- 🎉 Header --}}
    <div class="text-center mb-6">
        <div class="flex justify-center items-center mb-4">
            <img src="{{ asset('images/logo.svg') }}" alt="Kuis Selesai" class="w-24 h-24">
        </div>
        <h2 class="text-2xl font-bold text-[#2A8E9E] mb-2">Kuis Telah Selesai!</h2>
        <p class="text-gray-600">
            Terima kasih, <span class="font-semibold">{{ $user->name ?? 'Mahasiswa' }}</span> 
            telah menyelesaikan kuis adaptif ini.
        </p>
    </div>

    <hr class="my-6">

    {{-- 📊 Ringkasan Nilai --}}
    <div class="grid grid-cols-3 text-center mb-8">
        <div>
            <p class="text-3xl font-bold text-[#2A8E9E]">{{ $totalQuestions ?? 0 }}</p>
            <p class="text-gray-600 text-sm">Total Soal</p>
        </div>
        <div>
            <p class="text-3xl font-bold text-green-600">{{ $totalCorrect ?? 0 }}</p>
            <p class="text-gray-600 text-sm">Benar</p>
        </div>
        <div>
            <p class="text-3xl font-bold text-red-600">{{ $totalWrong ?? 0 }}</p>
            <p class="text-gray-600 text-sm">Salah</p>
        </div>
    </div>

    {{-- 📘 Diagnostik per Topik --}}
    <div class="bg-[#E9F3F4] p-4 rounded-xl">
        <h3 class="text-lg font-semibold text-[#2A8E9E] mb-3">Analisis Per Topik</h3>

        @forelse ($diagnostics as $d)
            <div class="flex justify-between items-center bg-white rounded-lg shadow-sm px-4 py-2 mb-2">
                <span class="font-medium text-gray-700">
                    {{ $d->topic->name ?? 'Topik Tidak Dikenal' }}
                </span>

                @switch($d->status)
                    @case('paham')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">Paham</span>
                        @break
                    @case('parsial')
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">Parsial</span>
                        @break
                    @case('miskonsepsi')
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">Miskonsepsi</span>
                        @break
                    @case('belum')
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm font-medium">Belum Tuntas</span>
                        @break
                    @default
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-medium">Selesai</span>
                @endswitch
            </div>
        @empty
            <p class="text-gray-600 text-sm">Belum ada data analisis per topik.</p>
        @endforelse
    </div>

    <hr class="my-6">

    {{-- 🔘 Tombol Aksi --}}
    <div class="flex justify-between">
        <a href="{{ route('mahasiswa.kuis') }}" 
           class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium px-5 py-2 rounded-md transition-all">
            ← Kembali ke Daftar Kuis
        </a>

        <a href="{{ route('mahasiswa.hasil-kuis') }}" 
           class="bg-[#2A8E9E] hover:bg-[#237a88] text-white font-medium px-5 py-2 rounded-md transition-all">
            📊 Lihat Detail Hasil
        </a>
    </div>

</div>
@endsection
