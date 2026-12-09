<?php

namespace App\Console\Commands;

use App\Models\Bill;
use App\Models\BillingPeriod;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportBillsCsv extends Command
{
    protected $signature = 'billing:export {period : Billing month, e.g. 2026-12} {--path= : Where to write the CSV}';

    protected $description = 'Export the inputs and totals of a period\'s bills to CSV for the independent Excel check (PRD section 6)';

    public function handle(): int
    {
        $period = BillingPeriod::where('period', $this->argument('period'))->first();

        if (! $period) {
            $this->error('No billing period '.$this->argument('period').'.');

            return self::FAILURE;
        }

        $path = $this->option('path') ?: storage_path("app/exports/bills-{$period->period}.csv");
        File::ensureDirectoryExists(dirname($path));

        $file = fopen($path, 'w');
        fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads the file correctly
        $put = fn (array $row) => fputcsv($file, $row, ',', '"', '\\');

        $put([
            'bill_number', 'subscriber', 'plan', 'amperage', 'consumption_kwh', 'kwh_price',
            'fixed_charge', 'carried_balance', 'adjustment_total', 'app_total_due', 'previous_reading', 'current_reading',
        ]);

        $count = 0;

        Bill::with(['subscriber', 'billingPeriod', 'reading'])
            ->where('billing_period_id', $period->id)
            ->chunkById(100, function ($bills) use ($put, &$count) {
                foreach ($bills as $bill) {
                    $put([
                        $bill->number(),
                        $bill->subscriber->full_name,
                        $bill->billing_type,
                        $bill->amperage,
                        $bill->consumption_kwh,                // empty for fixed plans
                        $bill->kwh_price,                      // empty for fixed plans
                        $bill->fixed_charge,
                        $bill->carried_balance,
                        $bill->adjustment_total ?? '0.00',     // column arrives in section 3
                        $bill->total_due,
                        $bill->reading?->previous_value,       // empty for fixed plans
                        $bill->reading?->current_value,
                    ]);
                    $count++;
                }
            });

        fclose($file);
        $this->info("Exported {$count} bills to {$path}");

        return self::SUCCESS;
    }
}
