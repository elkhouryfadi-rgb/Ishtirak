<?php

namespace App\Console\Commands;

use App\Models\BillingPeriod;
use App\Models\Reading;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class DevFillReadings extends Command
{
    protected $signature = 'dev:fill-readings';

    protected $description = 'DEV ONLY: create a reading for every metered subscriber in the open period, continuing from their last reading';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('This command only runs in the local environment.');

            return self::FAILURE;
        }

        $period = BillingPeriod::open()->first();
        if (! $period) {
            $this->error('No open period. Set the tariff for the next month first.');

            return self::FAILURE;
        }

        $fallbackReader = User::role('reader')->first() ?? User::first();
        $created = 0;

        Subscriber::with('route')->where('billing_type', 'metered')->each(function (Subscriber $s) use ($period, $fallbackReader, &$created) {
            if (Reading::where('subscriber_id', $s->id)->where('billing_period_id', $period->id)->exists()) {
                return;
            }

            $last = Reading::where('subscriber_id', $s->id)->orderByDesc('billing_period_id')->first();
            $previous10 = (int) round(((float) ($last?->current_value ?? $s->initial_reading)) * 10);
            $consumption10 = 100 + ($s->id * 37 % 900);   // 10.0 to 99.9 kWh
            $current10 = $previous10 + $consumption10;

            $tenths = fn (int $v) => sprintf('%d.%d', intdiv($v, 10), $v % 10);

            Reading::create([
                'client_uuid' => (string) Str::uuid(),
                'subscriber_id' => $s->id,
                'billing_period_id' => $period->id,
                'reader_id' => $s->route?->reader_id ?? $fallbackReader->id,
                'previous_value' => $tenths($previous10),
                'current_value' => $tenths($current10),
                'consumption_kwh' => $tenths($consumption10),
                'is_flagged' => false,
                'recorded_at' => now(),
            ]);
            $created++;
        });

        $this->info("Created {$created} readings for {$period->period}.");

        return self::SUCCESS;
    }
}
