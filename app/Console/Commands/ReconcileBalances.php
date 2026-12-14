<?php

namespace App\Console\Commands;

use App\Actions\ReconcileOpeningBalance;
use App\Models\Household;
use Illuminate\Console\Command;

class ReconcileBalances extends Command
{
    protected $signature = 'balances:reconcile {--apply : Write the new opening balances}';

    protected $description = 'Align household opening balances with their wallet accounts';

    public function handle(ReconcileOpeningBalance $reconcile): int
    {
        $changes = 0;

        foreach (Household::has('accounts')->lazyById() as $household) {
            $current = round((float) $household->initial_balance, 2);
            $expected = $reconcile->expected($household);

            if ($current === $expected) {
                continue;
            }

            $changes++;
            $this->line(sprintf('Household %d: %.2f -> %.2f', $household->id, $current, $expected));

            if ($this->option('apply')) {
                $reconcile->handle($household);
            }
        }

        $this->info(match (true) {
            $changes === 0 => 'All household balances already match.',
            (bool) $this->option('apply') => "Updated {$changes} household(s).",
            default => "{$changes} household(s) differ. Run again with --apply to update.",
        });

        return self::SUCCESS;
    }
}
