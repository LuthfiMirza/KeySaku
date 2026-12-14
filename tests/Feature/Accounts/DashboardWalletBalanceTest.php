<?php

namespace Tests\Feature\Accounts;

use App\Livewire\Accounts\ManageAccounts;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardWalletBalanceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_adding_an_account_raises_the_dashboard_balance(): void
    {
        $this->createAccount('BCA', '750000');

        $this->assertBalancesAgree(750000);
    }

    public function test_editing_an_account_balance_moves_the_dashboard_balance(): void
    {
        $account = $this->createAccount('BCA', '750000');

        Livewire::test(ManageAccounts::class)
            ->call('openEdit', $account->id)
            ->set('balance', '500000')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertBalancesAgree(500000);
    }

    public function test_deleting_an_account_with_transactions_removes_its_balance(): void
    {
        $account = $this->createAccount('BCA', '750000');
        $category = $this->user->household->categories()->where('type', Category::TYPE_EXPENSE)->firstOrFail();

        Transaction::create([
            'user_id' => $this->user->id,
            'household_id' => $this->user->household->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'type' => Transaction::TYPE_EXPENSE,
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
            'source' => Transaction::SOURCE_MANUAL,
        ]);

        $this->assertBalancesAgree(700000);

        Livewire::test(ManageAccounts::class)
            ->call('confirmDelete', $account->id)
            ->call('delete');

        $this->assertBalancesAgree(0);
    }

    public function test_inactive_account_is_left_out_of_the_dashboard_balance(): void
    {
        $account = $this->createAccount('BCA', '750000');

        Livewire::test(ManageAccounts::class)->call('toggleActive', $account->id);

        $this->assertBalancesAgree(0);
    }

    private function createAccount(string $name, string $balance): Account
    {
        Livewire::test(ManageAccounts::class)
            ->call('openCreate')
            ->set('name', $name)
            ->set('type', Account::TYPE_BANK)
            ->set('balance', $balance)
            ->call('save')
            ->assertHasNoErrors();

        return $this->user->household->accounts()->where('name', $name)->firstOrFail();
    }

    private function assertBalancesAgree(float $expected): void
    {
        $wallet = (float) $this->user->household->accounts()->where('is_active', true)->sum('balance');

        $this->assertSame($expected, $wallet);
        $this->assertSame($expected, (float) $this->get(route('dashboard'))->viewData('netBalance'));
    }
}
