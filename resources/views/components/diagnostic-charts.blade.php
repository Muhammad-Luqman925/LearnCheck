@props(['diagnostics', 'chartKey' => null])

@php
    // --- data dummy sementara (nanti tinggal ganti data real) ---
    $distribution = [
        'Benar + Yakin' => 5,
        'Benar + Ragu'  => 2,
        'Salah + Yakin' => 3,
        'Salah + Ragu'  => 1,
    ];

    $topics = $diagnostics->pluck('topic.name')->unique();
    if ($topics->isEmpty()) {
        $topics = collect(['Cermin Datar', 'Cermin Cembung', 'Lensa Datar', 'Lensa Cekung', 'Pembiasan']);
    }
    $topicCounts = [];
    foreach ($topics as $topic) {
        $topicCounts[$topic] = rand(1, 3);
    }

    // id unik supaya tidak tabrakan saat Livewire re-render
    $key = $chartKey ?: uniqid('chart_');
    $donutId = "dist_{$key}";
    $barId   = "prog_{$key}";
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 place-items-center mt-4">
    {{-- Donut --}}
    <div class="w-full max-w-[520px] h-[260px]" wire:ignore>
        <canvas id="{{ $donutId }}"></canvas>
    </div>

    {{-- Bar --}}
    <div class="w-full max-w-[520px] h-[260px]" wire:ignore>
        <canvas id="{{ $barId }}"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    // pastikan sekali render → hancurkan chart lama kalau ada
    window.__lcCharts = window.__lcCharts || {};
    const kill = (id) => { if (window.__lcCharts[id]) { window.__lcCharts[id].destroy(); delete window.__lcCharts[id]; } };

    const baseOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { color: 'white', font: { size: 12 } } } },
    };

    function renderCharts() {
        // donut
        kill('{{ $donutId }}');
        window.__lcCharts['{{ $donutId }}'] = new Chart(
            document.getElementById('{{ $donutId }}').getContext('2d'),
            {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($distribution)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($distribution)) !!},
                        backgroundColor: ['#22c55e','#86efac','#f97316','#facc15'],
                        borderWidth: 0
                    }]
                },
                options: { ...baseOptions, cutout: '65%' }
            }
        );

        // bar
        kill('{{ $barId }}');
        window.__lcCharts['{{ $barId }}'] = new Chart(
            document.getElementById('{{ $barId }}').getContext('2d'),
            {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($topicCounts)) !!},
                    datasets: [{
                        label: 'Jumlah Soal',
                        data: {!! json_encode(array_values($topicCounts)) !!},
                        backgroundColor: '#14b8a6',
                        borderRadius: 6
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: 'white', font: { size: 11 } } },
                        y: {
                            ticks: { color: 'white', stepSize: 1, beginAtZero: true, font: { size: 11 } },
                            title: { display: true, text: 'Jumlah Soal', color: 'white' }
                        }
                    }
                }
            }
        );
    }

    // render sekali dan juga saat Filament/Livewire ganti halaman
    document.addEventListener('DOMContentLoaded', renderCharts);
    document.addEventListener('filament:page-load', renderCharts);
})();
</script>
@endpush
