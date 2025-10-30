<?php

namespace App\Filament\Widgets;

use App\Models\Topic;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSession;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStats extends BaseWidget
{   
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected function getStats(): array
    {
        return [
            Stat::make('Topik Aktif', Topic::where('is_active', true)->count())
                ->description('Jumlah topik siap digunakan')
                ->icon('heroicon-o-book-open')
                ->color('success'),

            Stat::make('Total Soal', Question::count())
                ->description('Jumlah seluruh soal di bank soal')
                ->icon('heroicon-o-document-text')
                ->color('info'),

            Stat::make('Kuis Dibuat', Quiz::count())
                ->description('Total kuis yang pernah dibuat')
                ->icon('heroicon-o-academic-cap')
                ->color('warning'),

            Stat::make('Mahasiswa Aktif', QuizSession::distinct('user_id')->count('user_id'))
                ->description('Jumlah mahasiswa yang pernah mengerjakan')
                ->icon('heroicon-o-users')
                ->color('primary'),
        ];
    }
}
