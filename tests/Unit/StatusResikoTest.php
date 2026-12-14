<?php

namespace Tests\Unit;

use App\Support\StatusResiko;
use PHPUnit\Framework\TestCase;

class StatusResikoTest extends TestCase
{
    public function test_it_assigns_the_expected_status_and_color_at_range_boundaries(): void
    {
        $expected = [
            0 => ['Risiko Rendah', 'bg-success text-white', '#198754'],
            29 => ['Risiko Rendah', 'bg-success text-white', '#198754'],
            30 => ['Risiko Sedang', 'bg-primary text-white', '#0d6efd'],
            59 => ['Risiko Sedang', 'bg-primary text-white', '#0d6efd'],
            60 => ['Risiko Tinggi', 'bg-warning text-dark', '#ffc107'],
            79 => ['Risiko Tinggi', 'bg-warning text-dark', '#ffc107'],
            80 => ['Risiko Sangat Tinggi', 'bg-danger text-white', '#dc3545'],
            100 => ['Risiko Sangat Tinggi', 'bg-danger text-white', '#dc3545'],
        ];

        foreach ($expected as $percentage => $status) {
            $this->assertSame(
                ['label' => $status[0], 'class' => $status[1], 'color' => $status[2]],
                StatusResiko::dariPersentase((float) $percentage)
            );
        }
    }

    public function test_it_returns_display_labels_for_examination_scores(): void
    {
        $expected = [
            '0.0' => 'Sudah Terpenuhi',
            '2.5' => 'Sudah Sebagian Terpenuhi',
            '5.0' => 'Belum Terpenuhi',
        ];

        foreach ($expected as $score => $label) {
            $this->assertSame(
                $label,
                StatusResiko::labelDariSkorPenutupan($score)
            );
        }
    }
}
