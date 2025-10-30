<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

// 🔹 Import semua widget yang tampil di dashboard
use App\Filament\Widgets\WelcomeDosen;
use App\Filament\Widgets\OverviewStats;
use App\Filament\Widgets\TopicComparisonApexChart;
use App\Filament\Widgets\TopicDifficultyChart;

class Dashboard extends BaseDashboard
{
    // 🔹 Icon di sidebar menu
    protected static ?string $navigationIcon = 'heroicon-o-home';

    // 🔹 Gunakan layout default bawaan Filament (tidak override blade)
    protected static array $widgets = [
        WelcomeDosen::class,              // 👋 Sapaan Dosen
        OverviewStats::class,             // 📊 Statistik ringkas (Topik, Soal, Mahasiswa)
        TopicComparisonApexChart::class,
        TopicDifficultyChart::class,
    ];
}
