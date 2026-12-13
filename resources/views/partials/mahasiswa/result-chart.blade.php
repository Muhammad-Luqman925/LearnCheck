<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Donut Chart --}}
    <div class="bento-card p-6 flex flex-col items-center justify-between">
        <div class="w-full mb-4">
            <h3 class="text-base font-bold lc-text-primary">Distribusi Pola Jawaban & Keyakinan</h3>
            <p class="text-xs lc-text-secondary">Kombinasi ketepatan konsep Tier 1 dan tingkat keyakinan Tier 2</p>
        </div>
        <div class="relative w-full max-w-[290px] aspect-square">
            <canvas id="patternChart"></canvas>
        </div>
    </div>

    {{-- Bar Chart --}}
    <div class="bento-card p-6 flex flex-col justify-between">
        <div class="w-full mb-4">
            <h3 class="text-base font-bold lc-text-primary">Sebaran Soal per Materi Fisika</h3>
            <p class="text-xs lc-text-secondary">Jumlah butir soal adaptif yang dikerjakan di tiap topik</p>
        </div>
        <div class="relative w-full h-[270px]">
            <canvas id="topicChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const patternData = @json(array_values($patternCounts));
    const patternLabels = @json(array_keys($patternCounts));
    const topicLabels = @json(collect($topicProgress)->pluck('topic'));
    const topicCounts = @json(collect($topicProgress)->pluck('count'));

    let donutInstance = null;
    let barInstance = null;

    function buildCharts() {
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#A3988E' : '#6E655D';
        const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(23,20,18,0.07)';
        const borderColor = isDark ? '#171412' : '#FFFFFF';

        if (donutInstance) donutInstance.destroy();
        if (barInstance) barInstance.destroy();

        const patternEl = document.getElementById('patternChart');
        if (patternEl) {
            donutInstance = new Chart(patternEl, {
                type: 'doughnut',
                data: {
                    labels: patternLabels,
                    datasets: [{
                        data: patternData,
                        backgroundColor: ['#22C55E', '#F59E0B', '#EF4444', '#F97316'],
                        borderColor: borderColor,
                        borderWidth: 3,
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: textColor, font: { size: 12 }, padding: 14 }
                        }
                    }
                }
            });
        }

        const topicEl = document.getElementById('topicChart');
        if (topicEl) {
            barInstance = new Chart(topicEl, {
                type: 'bar',
                data: {
                    labels: topicLabels,
                    datasets: [{
                        label: 'Jumlah Soal Dikerjakan',
                        data: topicCounts,
                        backgroundColor: '#FF6B1A',
                        borderRadius: 10,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, color: textColor },
                            grid: { color: gridColor }
                        },
                        x: {
                            ticks: { color: textColor },
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    }

    buildCharts();
    window.addEventListener('learncheck-theme-changed', buildCharts);
});
</script>
