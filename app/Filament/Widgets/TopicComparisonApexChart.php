<?php

namespace App\Filament\Widgets;

use App\Models\QuizSession;
use App\Models\Major;
use App\Models\ClassModel;
use App\Models\Quiz;
use App\Models\User; // 👈 Wajib di-import
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Filament\Forms\Components\Select;

class TopicComparisonApexChart extends ApexChartWidget
{
    protected static ?int $sort = 3;
    protected static ?string $chartId = 'topicComparisonApexChart';
    protected static ?string $heading = 'Sebaran Kategori Pemahaman Mahasiswa';
    
    // Ukuran tetap
    protected int|string|array $columnSpan = '1/2';
    protected static ?string $maxHeight = '280px';

    protected function getFormSchema(): array
    {
        return [
            // 🔹 1. Dropdown Universitas (DIPERBAIKI)
            Select::make('university')
                ->label('Universitas')
                ->options(function () {
                    // Ambil langsung dari tabel User, jangan via QuizSession
                    return User::where('role', 'mahasiswa')
                        ->whereNotNull('university')
                        ->distinct()
                        ->pluck('university', 'university')
                        ->toArray();
                })
                ->placeholder('Semua Universitas')
                ->searchable()
                ->reactive()
                ->afterStateUpdated(fn() => $this->updateChart()),
                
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
                ->disabled(fn($get) => !$get('major_id')) // Disable kalau jurusan belum dipilih
                ->afterStateUpdated(fn () => $this->updateChart()),

            Select::make('quiz_id')
                ->label('Kuis')
                ->options(function ($get) {
                    $classId = $get('class_id');
                    if (!$classId) {
                        return Quiz::pluck('title', 'id')->toArray();
                    }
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

    public function updateChart(): void
    {
        $this->dispatch('updateOptions', [
            'series' => $this->getOptions()['series'],
            'xaxis' => $this->getOptions()['xaxis'],
            'yaxis' => $this->getOptions()['yaxis'],
        ]);
    }

    protected function getOptions(): array
    {
        $major = $this->filterFormData['major_id'] ?? null;
        $class = $this->filterFormData['class_id'] ?? null;
        $quiz  = $this->filterFormData['quiz_id'] ?? null;
        $university = $this->filterFormData['university'] ?? null;

        $sessions = QuizSession::query()
            ->whereNotNull('finished_at')
            ->with('answers')
            // Filter Universitas
            ->when($university, fn($q) => $q->whereHas('user', fn($u) => $u->where('university', $university)))
            // Filter Jurusan
            ->when($major, fn($q) => $q->whereHas('user', fn($u) => $u->where('major_id', $major)))
            // Filter Kelas
            ->when($class, fn($q) => $q->whereHas('user', fn($u) => $u->where('class_id', $class)))
            // Filter Kuis
            ->when($quiz, fn($q) => $q->where('quiz_id', $quiz))
            ->get();

        $counts = [
            'Paham benar' => 0,
            'Parsial / transisi' => 0,
            'Miskonsepsi lemah' => 0,
            'Miskonsepsi kuat' => 0,
        ];

        foreach ($sessions as $session) {
            $totalScore = 0;
            $jumlahSoal = $session->answers->count();
            if ($jumlahSoal == 0) continue;

            foreach ($session->answers as $ans) {
                $confC = strtolower($ans->confidence_concept);
                $confR = strtolower($ans->confidence_reason);
                $isA = $ans->is_correct_answer;
                $isR = $ans->is_correct_reason;

                if ($isA && $isR) $totalScore += 3;
                elseif ($isA xor $isR) $totalScore += 2;
                elseif (!$isA && !$isR && (in_array($confC, ['ragu','tidak yakin','sama sekali tidak yakin']) || in_array($confR, ['ragu','tidak yakin','sama sekali tidak yakin']))) $totalScore += 1;
                else $totalScore += 0;
            }

            $average = $totalScore / $jumlahSoal;

            if ($average >= 2.5) $counts['Paham benar']++;
            elseif ($average >= 1.5) $counts['Parsial / transisi']++;
            elseif ($average >= 0.5) $counts['Miskonsepsi lemah']++;
            else $counts['Miskonsepsi kuat']++;
        }

        // Logic Sumbu Y (Kelipatan 10)
        $maxValue = max(array_values($counts));
        $yAxisMax = $maxValue > 0 ? ceil($maxValue / 10) * 10 : 10;
        $tickAmount = $yAxisMax / 10;

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 280,
                'toolbar' => ['show' => false],
            ],
            'series' => [
                [
                    'name' => 'Jumlah Mahasiswa',
                    'data' => array_values($counts),
                ],
            ],
            'xaxis' => [
                'categories' => [
                    ['Paham benar', '(2.5 - 3.0)'],       
                    ['Parsial / transisi', '(1.5 - 2.4)'], 
                    ['Miskonsepsi lemah', '(0.5 - 1.4)'],  
                    ['Miskonsepsi kuat', '(0.0 - 0.4)']    
                ],
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                        'fontSize' => '11px',
                        'fontWeight' => 600,
                    ],
                ],
            ],
            'yaxis' => [
                'min' => 0,
                'max' => $yAxisMax,
                'tickAmount' => $tickAmount,
                'title' => [
                    'text' => 'Jumlah Mahasiswa',
                    'style' => ['fontSize' => '10px']
                ],
            ],
            'colors' => ['#22c55e', '#eab308', '#f97316', '#ef4444'], 
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 4,
                    'horizontal' => false,
                    'distributed' => true,
                    'columnWidth' => '45%',
                ],
            ],
            'dataLabels' => [
                'enabled' => true,
                'offsetY' => -20,
                'style' => [
                    'colors' => ['#374151']
                ]
            ],
            'legend' => ['show' => false],
            'grid' => [
                'show' => true,
                'borderColor' => '#f3f4f6',
                'strokeDashArray' => 4,
            ],
        ];
    }
    
    public function updatedFilterFormData(): void
    {
        $this->updateChart();
    }
}