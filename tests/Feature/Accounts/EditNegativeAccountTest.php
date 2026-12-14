<?php

namespace Tests\Feature\Accounts;

use App\Livewire\Accounts\ManageAccounts;
use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditNegativeAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_with_a_negative_balance_can_be_renamed(): void
    {
        $user = User::factory()->create();
        $account = $user->household->accounts()->create([
            'user_id' => $user->id,
            'name' => 'GoPay',
            'type' => Account::TYPE_EWALLET,
            'balance' => -340000,
            'is_active' => true,
        ]);

        Livewire::actingAs($user)
            ->test(ManageAccounts::class)
            ->call('openEdit', $account->id)
            ->set('name', 'GoPay Utama')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('GoPay Utama', $account->fresh()->name);
        $this->assertSame('-340000.00', $account->fresh()->balance);
    }

    public function test_new_account_still_rejects_a_negative_balance(): void
    {
        Livewire::actingAs(User::factory()->create())
            ->test(ManageAccounts::class)
            ->call('openCreate')
            ->set('name', 'GoPay')
            ->set('balance', '-1000')
            ->call('save')
            ->assertHasErrors(['balance' => 'min']);
    }
}
