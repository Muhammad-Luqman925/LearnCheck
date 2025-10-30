<div class="mt-10 bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
    <h3 class="text-xl font-semibold text-[#2A8E9E] mb-6 text-center ">
        Visualisasi Hasil Diagnostik
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex justify-center">
            <canvas id="patternChart" width="200" height="200"></canvas>
        </div>

        <div class="flex justify-center">
            <canvas id="topicChart" width="200" height="200"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const patternChart = new Chart(document.getElementById('patternChart'), {
        type: 'doughnut',
        data: {
            labels: ['Benar + Yakin', 'Benar + Ragu', 'Salah + Yakin', 'Salah + Ragu'],
            datasets: [{
                data: [
                    {{ $record->answers()->where('is_correct_answer', true)->whereIn('confidence_concept', ['Yakin','Sangat yakin'])->count() }},
                    {{ $record->answers()->where('is_correct_answer', true)->whereIn('confidence_concept', ['Ragu','Tidak yakin','Sama sekali tidak yakin'])->count() }},
                    {{ $record->answers()->where('is_correct_answer', false)->whereIn('confidence_concept', ['Yakin','Sangat yakin'])->count() }},
                    {{ $record->answers()->where('is_correct_answer', false)->whereIn('confidence_concept', ['Ragu','Tidak yakin','Sama sekali tidak yakin'])->count() }},
                ],
                backgroundColor: ['#16a34a', '#4ade80', '#f97316', '#fde047'],
                borderWidth: 1,
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });

    const topicLabels = {!! json_encode($record->quiz->topics->pluck('name')) !!};
    const topicCounts = {!! json_encode(
        $record->quiz->topics->map(fn($topic) => 
            $record->answers()->whereHas('question', fn($q) => 
                $q->where('topic_id', $topic->id)
            )->count()
        )
    ) !!};
    new Chart(document.getElementById('topicChart'), {
        type: 'bar',
        data: {
            labels: topicLabels,
            datasets: [{
                label: 'Jumlah Soal',
                data: topicCounts,
                backgroundColor: '#2A8E9E'
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true },
                x: { ticks: { color: '#555' } }
            },
            plugins: { legend: { display: false } }
        }
    });
});
</script>
