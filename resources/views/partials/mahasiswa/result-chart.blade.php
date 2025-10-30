{{-- resources/views/partials/mahasiswa/result-chart.blade.php --}}

<div class="max-w-6xl mx-auto my-8 grid grid-cols-1 md:grid-cols-2 gap-8 px-4">
    {{-- 🔹 Donut Chart --}}
    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center justify-center">
        <h3 class="font-semibold text-center mb-3 text-gray-800">
            Distribusi Pola Jawaban dan Keyakinan
        </h3>

        {{-- Bungkus chart agar proporsional --}}
        <div class="relative w-[80%] max-w-[300px] aspect-square">
            <canvas id="patternChart"></canvas>
        </div>
    </div>

    {{-- 🔹 Bar Chart --}}
    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center justify-center">
        <h3 class="font-semibold text-center mb-3 text-gray-800">
            Progress Jawaban per Materi
        </h3>

        <div class="relative w-[90%] max-w-[450px] h-[260px]">
            <canvas id="topicChart"></canvas>
        </div>
    </div>
</div>

{{-- ✅ Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    // ===== Donut Chart =====
    const patternData = @json(array_values($patternCounts));
    const patternLabels = @json(array_keys($patternCounts));

    new Chart(document.getElementById('patternChart'), {
        type: 'doughnut',
        data: {
            labels: patternLabels,
            datasets: [{
                data: patternData,
                backgroundColor: ['#22C55E', '#86EFAC', '#F87171', '#FBBF24'],
                borderColor: '#ffffff',
                borderWidth: 2,
                hoverOffset: 10,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 12 } }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            return `${label}: ${value} jawaban`;
                        }
                    }
                }
            },
            layout: {
                padding: { top: 10, bottom: 10 }
            }
        }
    });

    // ===== Bar Chart =====
    const topicLabels = @json(collect($topicProgress)->pluck('topic'));
    const topicCounts = @json(collect($topicProgress)->pluck('count'));

    new Chart(document.getElementById('topicChart'), {
        type: 'bar',
        data: {
            labels: topicLabels,
            datasets: [{
                label: 'Jumlah Soal Dikerjakan',
                data: topicCounts,
                backgroundColor: '#2A8E9E',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    title: { display: true, text: 'Jumlah Soal' },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    title: { display: true, text: 'Materi / Topik' },
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ` ${context.parsed.y} soal`;
                        }
                    }
                }
            },
            animation: {
                duration: 900,
                easing: 'easeOutQuart'
            }
        }
    });
});
</script>
