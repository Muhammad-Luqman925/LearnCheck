<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DiagnosticCharts extends Component
{
    public $diagnostics;
    public $title;

    public function __construct($diagnostics, $title = 'Analisis Jawaban')
    {
        $this->diagnostics = $diagnostics;
        $this->title = $title;
    }

    public function render()
    {
        return view('components.diagnostic-charts');
    }
}
