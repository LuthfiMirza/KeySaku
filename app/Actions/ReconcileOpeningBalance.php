<?php

namespace App\Actions;

use App\Models\Household;
use App\Models\Transaction;

class ReconcileOpeningBalance
{
    /**
     * Opening balance that makes the dashboard total agree with the wallet
     * accounts. Transactions without an account are left out on purpose, so
     * the dashboard keeps counting them on top of the account balances.
     */
    public function expected(Household $household): float
    {
        $assigned = $household->transactions()->whereNotNull('account_id');

        $income = (float) (clone $assigned)->where('type', Transaction::TYPE_INCOME)->sum('amount');
        $expense = (float) (clone $assigned)->where('type', Transaction::TYPE_EXPENSE)->sum('amount');

        return round((float) $household->accounts()->sum('balance') - $income + $expense, 2);
    }

    public function handle(Household $household): void
    {
        $household->update(['initial_balance' => $this->expected($household)]);
    }
}
