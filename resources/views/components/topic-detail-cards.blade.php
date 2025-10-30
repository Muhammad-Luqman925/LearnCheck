@props(['diagnostics'])

@php
$diagnostics = $diagnostics ?? collect();
if ($diagnostics->isEmpty()) {
    $diagnostics = collect([
        (object)['topic' => (object)['name' => 'Cermin Datar'], 'classification' => 'paham', 'feedback' => 'Kamu memahami konsep Cermin Datar.'],
        (object)['topic' => (object)['name' => 'Pembiasan'], 'classification' => 'miskonsepsi', 'feedback' => 'Masih ada miskonsepsi pada pembiasan.'],
        (object)['topic' => (object)['name' => 'Lensa Datar'], 'classification' => 'error', 'feedback' => 'Terjadi kesalahan konsep pada Lensa Datar.'],
        (object)['topic' => (object)['name' => 'Lensa Datar'], 'classification' => 'error', 'feedback' => 'Terjadi kesalahan konsep pada Lensa Datar.'],
        (object)['topic' => (object)['name' => 'Lensa Datar'], 'classification' => 'error', 'feedback' => 'Terjadi kesalahan konsep pada Lensa Datar.'],
    ]);
}
    $colors = [
        'paham' => ['circle' => 'bg-green-500', 'text' => 'text-green-400'],
        'miskonsepsi' => ['circle' => 'bg-yellow-400', 'text' => 'text-yellow-400'],
        'error' => ['circle' => 'bg-red-500', 'text' => 'text-red-400'],
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    @foreach ($diagnostics as $diag)
        <div class="flex items-start space-x-4 p-5 rounded-2xl border border-gray-700/60 bg-gray-800/70 hover:bg-gray-800 transition">
            {{-- Icon warna --}}
            <div class="flex-shrink-0 mt-1">
                <div class="w-5 h-5 rounded-full {{ $colors[$diag->classification]['circle'] ?? 'bg-gray-500' }}"></div>
            </div>

            {{-- Isi konten --}}
            <div>
                <h3 class="font-semibold text-white text-base">{{ $diag->topic->name ?? 'Topik Tidak Dikenal' }}</h3>
                <p class="text-sm text-gray-400 mt-1">
                    <span class="{{ $colors[$diag->classification]['text'] ?? 'text-gray-300' }} font-medium">
                        Status: {{ ucfirst($diag->classification) }}
                    </span>
                </p>
                <p class="text-sm text-gray-400 mt-3 leading-relaxed">
                    Feedback: {{ $diag->feedback }}
                </p>
            </div>
        </div>
    @endforeach
</div>
