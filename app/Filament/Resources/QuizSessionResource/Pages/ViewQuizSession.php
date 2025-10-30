<?php

namespace App\Filament\Resources\QuizSessionResource\Pages;

use App\Filament\Resources\QuizSessionResource;
use Filament\Resources\Pages\ViewRecord;

class ViewQuizSession extends ViewRecord
{
    protected static string $resource = QuizSessionResource::class;

    // 🟢 tambahkan ini biar pakai view custom
    protected static string $view = 'filament.resources.quiz-session-resource.pages.view-quiz-session';
    
}
