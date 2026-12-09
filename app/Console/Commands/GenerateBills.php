<?php

namespace App\Console\Commands;

use App\Exceptions\BillingException;
use App\Models\BillingPeriod;
use App\Models\User;
use App\Services\Billing\BillingService;
use Illuminate\Console\Command;

class GenerateBills extends Command
{
    protected $signature = 'billing:generate {period : e.g. 2026-12} {--user= : id of the acting user} {--at= : unix time (with decimals) to wait for before starting} {--confirm-missing}';

    protected $description = 'Generate all bills for a period (same service as the Billing screen)';

    public function handle(BillingService $service): int
    {
        // Lets tests start several processes at the same instant.
        $at = (float) $this->option('at');
        while ($at > 0 && microtime(true) < $at) {
            usleep(200);
        }

        $period = BillingPeriod::where('period', $this->argument('period'))->first();
        $user = User::find($this->option('user'));

        if (! $period || ! $user) {
            $this->line('ERR NOT_FOUND');

            return self::FAILURE;
        }

        try {
            $summary = $service->generate($period, $user, (bool) $this->option('confirm-missing'));
        } catch (BillingException $e) {
            $this->line('ERR '.$e->errorCode);

            return self::FAILURE;
        }

        $this->line('OK '.$summary['bills_created']);

        return self::SUCCESS;
    }
}
