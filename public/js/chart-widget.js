document.addEventListener('alpine:init', () => {
    Alpine.data('topicChartHandler', () => ({
        selectedMajor: '',
        selectedClass: '',
        selectedQuiz: '',
        chart: null,

        async init() {
            await this.updateChart();
        },

        async loadClasses() {
            if (!this.selectedMajor) {
                const classSelect = this.$root.querySelector('[x-model=selectedClass]');
                classSelect.innerHTML = '<option value="">Semua</option>';
                return;
            }

            const res = await fetch(`/ajax/classes?major_id=${this.selectedMajor}`);
            const data = await res.json();

            const classSelect = this.$root.querySelector('[x-model=selectedClass]');
            classSelect.innerHTML = '<option value="">Semua</option>';
            Object.entries(data).forEach(([id, name]) => {
                classSelect.innerHTML += `<option value='${id}'>${name}</option>`;
            });
        },

        async updateChart() {
            const params = new URLSearchParams({
                major: this.selectedMajor,
                class: this.selectedClass,
                quiz: this.selectedQuiz,
            });

            const res = await fetch(`/ajax/chart-data?${params.toString()}`);
            const data = await res.json();

            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#e5e7eb' : '#111827';
            const gridColor = isDark ? '#374151' : '#e5e7eb';

            if (this.chart) {
                this.chart.data = data;
                this.chart.update();
                return;
            }

            const ctx = this.$root.querySelector('#topicChart').getContext('2d');
            this.chart = new Chart(ctx, {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: textColor } },
                        tooltip: {
                            callbacks: {
                                label: (context) => `${context.dataset.label}: ${context.parsed.y}%`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            title: { display: true, text: 'Persentase (%)', color: textColor },
                            ticks: { color: textColor },
                            grid: { color: gridColor },
                        },
                        x: {
                            title: { display: true, text: 'Topik', color: textColor },
                            ticks: { color: textColor },
                            grid: { color: gridColor },
                        }
                    }
                }
            });
        }
    }))
});
