<?php

namespace App\Filament\Widgets;

use App\Models\QuizAnswer;
use App\Models\Topic;
use App\Models\Major;
use App\Models\ClassModel;
use App\Models\Quiz;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Filament\Forms\Components\Select;
use App\Models\User;

class TopicDifficultyChart extends ApexChartWidget
{
    protected static ?string $chartId = 'topicDifficultyChart';
    protected static ?string $heading = 'Tingkat Kesulitan Mahasiswa per Topik';
    protected static ?int $sort = 4;
    protected static ?string $maxHeight = '280px';
    protected int|string|array $columnSpan = '1/2';

    // 🧩 Filter Dropdown
    protected function getFormSchema(): array
    {
        return [
            Select::make('university')
                ->label('Universitas')
                ->options(function () {
                    // Ambil list universitas langsung dari tabel User (lebih cepat & aman)
                    return User::where('role', 'mahasiswa')
                        ->whereNotNull('university')
                        ->distinct()
                        ->pluck('university', 'university') // key = value
                        ->toArray();
                })
                ->placeholder('Semua Universitas')
                ->searchable() // Biar enak dicari kalau banyak
                ->reactive()
                ->afterStateUpdated(fn() => $this->updateChart()),
                
            Select::make('major_id')
                ->label('Jurusan')
                ->options(Major::pluck('name', 'id')->toArray())
                ->placeholder('Semua')
                ->reactive()
                ->afterStateUpdated(fn() => $this->updateChart()),

            Select::make('class_id')
                ->label('Kelas')
                ->options(fn($get) =>
                    $get('major_id')
                        ? ClassModel::where('major_id', $get('major_id'))->pluck('name', 'id')->toArray()
                        : []
                )
                ->placeholder('Semua')
                ->reactive()
                ->afterStateUpdated(fn() => $this->updateChart()),

            Select::make('quiz_id')
                ->label('Kuis')
                ->options(function ($get) {
                    $classId = $get('class_id');
                    if (!$classId) {
                        return Quiz::pluck('title', 'id')->toArray();
                    }
                    return Quiz::whereHas('sessions.user', fn($q) => $q->where('class_id', $classId))
                        ->pluck('title', 'id')
                        ->toArray();
                })
                ->placeholder('Semua')
                ->reactive()
                ->afterStateUpdated(fn() => $this->updateChart()),
        ];
    }

    public function updateChart(): void
    {
        $this->dispatch('$refresh');
    }

    // 🔹 Data Chart
    protected function getOptions(): array
    {
        $major = $this->filterFormData['major_id'] ?? null;
        $class = $this->filterFormData['class_id'] ?? null;
        $quiz  = $this->filterFormData['quiz_id'] ?? null;
        $university = $this->filterFormData['university'] ?? null;

        $topics = Topic::with('questions.answers')->get()->map(function ($topic) use ($university,$major, $class, $quiz) {
            $answers = QuizAnswer::query()
                ->when($university, fn($q) =>
                    $q->whereHas('session.user', fn($u) => $u->where('university', $university))
                )

                ->when($major, fn($q) =>
                    $q->whereHas('session.user', fn($u) => $u->where('major_id', $major))
                )
                ->when($class, fn($q) =>
                    $q->whereHas('session.user', fn($u) => $u->where('class_id', $class))
                )
                ->when($quiz, fn($q) =>
                    $q->whereHas('session', fn($s) => $s->where('quiz_id', $quiz))
                )
                ->whereHas('question', fn($q) => $q->where('topic_id', $topic->id))
                ->get();

            $total = $answers->count();
            $wrong = $answers->where('is_correct_answer', false)->count();
            $difficulty = $total > 0 ? round(($wrong / $total) * 100, 1) : 0;

            return [
                'topic' => $topic->name,
                'difficulty' => $difficulty,
            ];
        });

        return [
            'chart' => [
                'type' => 'bar',
                'toolbar' => ['show' => false],
            ],
            'plotOptions' => [
                'bar' => [
                    'distributed' => true,
                    'borderRadius' => 6,
                    'horizontal' => false,
                ],
            ],
            'colors' => ['#22c55e', '#eab308', '#ef4444', '#dc2626', '#991b1b'], // hijau -> merah
            'series' => [[
                'name' => 'Tingkat Kesulitan (%)',
                'data' => $topics->pluck('difficulty')->toArray(),
            ]],
            'xaxis' => [
                'categories' => $topics->pluck('topic')->toArray(),
                'labels' => [
                    'style' => ['colors' => '#9ca3af', 'fontSize' => '12px'],
                ],
            ],
            'yaxis' => [
                'title' => ['text' => 'Persentase Jawaban Salah (%)'],
                'labels' => ['style' => ['colors' => '#9ca3af']],
            ],
            'dataLabels' => ['enabled' => true],
            'legend' => ['show' => false],
            'title' => [
                'text' => 'Peta Kesulitan Mahasiswa Berdasarkan Jawaban (Adaptif)',
                'align' => 'center',
            ],
        ];
    }

    public function updatedFilterFormData(): void
    {
        $this->updateChart();
    }
}
