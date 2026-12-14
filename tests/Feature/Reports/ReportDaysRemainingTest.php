<?php

namespace Tests\Feature\Reports;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportDaysRemainingTest extends TestCase
{
    use RefreshDatabase;

    public function test_days_remaining_is_a_whole_number(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 14)->setTime(13, 45));

        $this->actingAs(User::factory()->create())
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Sisa 17 hari');
    }
}
