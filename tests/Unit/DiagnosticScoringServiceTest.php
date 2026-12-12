<?php

namespace Tests\Unit;

use App\Models\QuizAnswer;
use App\Services\DiagnosticScoringService;
use PHPUnit\Framework\TestCase;

class DiagnosticScoringServiceTest extends TestCase
{
    private function makeAnswer(bool $c, bool $r, string $k1, string $k2): QuizAnswer
    {
        return new QuizAnswer([
            'is_correct_answer' => $c,
            'is_correct_reason' => $r,
            'confidence_concept' => $k1,
            'confidence_reason' => $k2,
        ]);
    }

    public function test_option_b_sound_understanding_returns_3(): void
    {
        $this->assertSame(3, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(true, true, 'Yakin', 'Yakin')
        ));

        $this->assertSame(3, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(true, true, 'Sangat yakin', 'Yakin')
        ));
    }

    public function test_option_b_partial_understanding_returns_2(): void
    {
        $this->assertSame(2, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(true, true, 'Yakin', 'Tidak yakin')
        ));

        $this->assertSame(2, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(true, true, 'Sama sekali tidak yakin', 'Sangat yakin')
        ));
    }

    public function test_option_b_weak_misconception_returns_1(): void
    {
        $this->assertSame(1, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(false, false, 'Tidak yakin', 'Yakin')
        ));

        $this->assertSame(1, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(false, false, 'Tidak yakin', 'Sama sekali tidak yakin')
        ));
    }

    public function test_option_b_strong_misconception_and_mixed_returns_0(): void
    {
        // !C && !R && K1 && K2 => 0
        $this->assertSame(0, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(false, false, 'Yakin', 'Sangat yakin')
        ));

        // C && !R => 0 (Opsi B: selain 3 kondisi di atas = 0)
        $this->assertSame(0, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(true, false, 'Yakin', 'Yakin')
        ));

        // !C && R => 0
        $this->assertSame(0, DiagnosticScoringService::calculateScore(
            $this->makeAnswer(false, true, 'Tidak yakin', 'Tidak yakin')
        ));
    }

    public function test_average_classification_thresholds(): void
    {
        $this->assertSame('Paham Benar', DiagnosticScoringService::classifyAverage(2.75)['short']);
        $this->assertSame('Parsial / Transisi', DiagnosticScoringService::classifyAverage(2.0)['short']);
        $this->assertSame('Miskonsepsi Lemah', DiagnosticScoringService::classifyAverage(1.0)['short']);
        $this->assertSame('Miskonsepsi Kuat', DiagnosticScoringService::classifyAverage(0.25)['short']);
    }
}
