<div>
    {{-- 🔹 Filter Form --}}
    <div class="mb-4">
        {{ $this->form }}
    </div>

    {{-- 🔹 Chart Section --}}
    <div
        x-data="{
            chart: null,
            init() {
                this.chart = new Chart(this.$refs.canvas, {
                    type: '{{ $this->getType() }}',
                    data: @js($this->getData()),
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: '#333' },
                            },
                        },
                    },
                })
            },
        }"
        class="relative h-80"
    >
        <canvas x-ref="canvas"></canvas>
    </div>
</div>
