<?php

namespace Tests\Feature\Accounts;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReconcileBalancesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_only_reports_differences_without_the_apply_option(): void
    {
        $household = $this->divergedHousehold();

        $this->artisan('balances:reconcile')->assertSuccessful();

        $this->assertSame('0.00', $household->fresh()->initial_balance);
    }

    public function test_apply_aligns_the_opening_balance_with_the_accounts(): void
    {
        $household = $this->divergedHousehold();

        $this->artisan('balances:reconcile', ['--apply' => true])->assertSuccessful();

        $this->assertSame('500000.00', $household->fresh()->initial_balance);
    }

    private function divergedHousehold()
    {
        $user = User::factory()->create();

        $user->household->accounts()->create([
            'user_id' => $user->id,
            'name' => 'BCA',
            'type' => Account::TYPE_BANK,
            'balance' => 500000,
            'is_active' => true,
        ]);

        return $user->household;
    }
}
