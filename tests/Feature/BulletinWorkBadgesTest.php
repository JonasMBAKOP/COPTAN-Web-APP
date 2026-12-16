<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class BulletinWorkBadgesTest extends TestCase
{
    public function test_coptan_award_thresholds_use_fixed_highlight_colors(): void
    {
        $belowHonorRoll = $this->renderBadges(11.99, 12);
        $atHonorRoll = $this->renderBadges(12, 12);
        $atEncouragement = $this->renderBadges(14, 12);
        $belowCongratulations = $this->renderBadges(14.99, 12);
        $atCongratulations = $this->renderBadges(15, 12);

        $this->assertStringNotContainsString('background:#FEF3C7', $belowHonorRoll);
        $this->assertStringContainsString('background:#FEF3C7', $atHonorRoll);
        $this->assertStringContainsString('background:#D1FAE5', $atEncouragement);
        $this->assertStringNotContainsString('background:#EDE9FE', $belowCongratulations);
        $this->assertStringContainsString('background:#EDE9FE', $atCongratulations);
    }

    private function renderBadges(float $average, int $honorRollMinimum): string
    {
        return Blade::render("@include('bulletins.partials.work-badges')", [
            'average' => $average,
            'honorRollMinimum' => $honorRollMinimum,
            'encouragementMinimum' => 14,
            'congratulationsMinimum' => 15,
            'councilCode' => null,
        ]);
    }
}
