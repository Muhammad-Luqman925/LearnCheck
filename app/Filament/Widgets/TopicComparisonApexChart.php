<?php

namespace App\Filament\Widgets;

use App\Models\QuizAnswer;
use App\Models\Topic;
use App\Models\Major;
use App\Models\ClassModel;
use App\Models\Quiz;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Filament\Forms\Components\Select;

class TopicComparisonApexChart extends ApexChartWidget
{   
    protected static ?int $sort = 3;
    protected static ?string $chartId = 'topicComparisonApexChart';
    protected static ?string $heading = 'Perbandingan Kategori Jawaban Mahasiswa per Topik';
        protected int|string|array $columnSpan = '1/2';
        protected static ?string $maxHeight = '280px';

    // 🔹 Filter Dropdowns
   protected function getFormSchema(): array
        {
            return [
                Select::make('major_id')
                    ->label('Jurusan')
                    ->options(Major::pluck('name', 'id')->toArray())
                    ->placeholder('Semua')
                    ->reactive()
                    ->afterStateUpdated(fn () => $this->updateChart()),

                Select::make('class_id')
                    ->label('Kelas')
                    ->options(fn ($get) => 
                        $get('major_id')
                            ? ClassModel::where('major_id', $get('major_id'))->pluck('name', 'id')->toArray()
                            : []
                    )
                    ->placeholder('Semua')
                    ->reactive()
                    ->afterStateUpdated(fn () => $this->updateChart()),

               Select::make('quiz_id')
                ->label('Kuis')
                ->options(function ($get) {
                    $classId = $get('class_id');

                    if (!$classId) {
                        // kalau belum pilih kelas → tampilkan semua kuis
                        return Quiz::pluck('title', 'id')->toArray();
                    }

                    // 🔹 Ambil kuis yang punya session dengan user dari kelas tersebut
                    return Quiz::whereHas('sessions.user', function ($q) use ($classId) {
                            $q->where('class_id', $classId);
                        })
                        ->pluck('title', 'id')
                        ->toArray();
                })
                ->placeholder('Semua')
                ->reactive()
                ->afterStateUpdated(fn () => $this->updateChart()),


            ];
        }

        // 🔹 Tambahkan fungsi ini
        public function updateChart(): void
        {
            $this->dispatch('$refresh'); // refresh data chart saat filter berubah
        }


    // 🔹 Data Chart
    protected function getOptions(): array
    {
        $major = $this->filterFormData['major_id'] ?? null;
        $class = $this->filterFormData['class_id'] ?? null;
        $quiz  = $this->filterFormData['quiz_id'] ?? null;

        $topics = Topic::pluck('name', 'id');
        $labels = [];
        $paham = [];
        $error = [];
        $miskonsepsi = [];

        foreach ($topics as $topicId => $topicName) {
            $labels[] = $topicName;

            $answers = QuizAnswer::query()
                ->whereHas('question', fn($q) => $q->where('topic_id', $topicId))
                ->when($major, fn($q) =>
                    $q->whereHas('session.user', fn($u) => $u->where('major_id', $major))
                )
                ->when($class, fn($q) =>
                    $q->whereHas('session.user', fn($u) => $u->where('class_id', $class))
                )
                ->when($quiz, fn($q) =>
                    $q->whereHas('session', fn($s) => $s->where('quiz_id', $quiz))
                )
                ->get();

            $paham[] = $answers->where('is_correct_answer', true)->where('is_correct_reason', true)->count();
            $error[] = $answers->where('is_correct_answer', true)->where('is_correct_reason', false)->count();
            $miskonsepsi[] = $answers->where('is_correct_answer', false)->count();
        }

        return [
            'chart' => [
                'type' => 'bar',
                'toolbar' => ['show' => false],
                'animations' => [
                    'enabled' => true,
                    'easing' => 'easeinout',
                    'speed' => 400,
                ],
            ],
            'plotOptions' => [
                'bar' => [
                    'horizontal' => false,
                    'columnWidth' => '60%',
                    'borderRadius' => 5,
                ],
            ],
            'dataLabels' => ['enabled' => false],
            'stroke' => [
                'show' => true,
                'width' => 2,
                'colors' => ['transparent'],
            ],
            'xaxis' => ['categories' => $labels],
            'yaxis' => ['title' => ['text' => 'Jumlah Jawaban']],
            'fill' => ['opacity' => 0.9],
            'legend' => ['position' => 'bottom'],
            'series' => [
                ['name' => 'Paham', 'data' => $paham, 'color' => '#22c55e'],
                ['name' => 'Error', 'data' => $error, 'color' => '#f59e0b'],
                ['name' => 'Miskonsepsi', 'data' => $miskonsepsi, 'color' => '#ef4444'],
            ],
        ];
    }

    // 🔹 Refresh chart setiap kali filter berubah
    public function updatedFilterFormData(): void
    {
        $this->updateChart();
    }
}
