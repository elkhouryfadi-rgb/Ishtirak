<?php

namespace App\Console\Commands;

use App\Models\BillingPeriod;
use App\Models\Reading;
use App\Models\Subscriber;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportBillInputs extends Command
{
    protected $signature = 'billing:export-inputs {period : e.g. 2026-12} {--path= : Where to write the CSV}';

    protected $description = 'Export only the raw inputs (plan, amperage, readings) for the independent Excel answer key';

    public function handle(): int
    {
        $period = BillingPeriod::where('period', $this->argument('period'))->first();

        if (! $period) {
            $this->error('No billing period '.$this->argument('period').'.');

            return self::FAILURE;
        }

        $readings = Reading::where('billing_period_id', $period->id)->get()->keyBy('subscriber_id');

        $path = $this->option('path') ?: storage_path("app/exports/inputs-{$period->period}.csv");
        File::ensureDirectoryExists(dirname($path));

        $file = fopen($path, 'w');
        fwrite($file, "\xEF\xBB\xBF");
        $put = fn (array $row) => fputcsv($file, $row, ',', '"', '\\');

        // No prices, no consumption, no totals: Excel works those out alone.
        $put(['subscriber', 'plan', 'amperage', 'previous_reading', 'current_reading']);

        foreach (Subscriber::orderBy('id')->get() as $subscriber) {
            $reading = $readings->get($subscriber->id);

            $put([
                $subscriber->full_name,
                $subscriber->billing_type,
                $subscriber->amperage,
                $reading?->previous_value,
                $reading?->current_value,
            ]);
        }

        fclose($file);
        $this->info("Exported inputs to {$path}");

        return self::SUCCESS;
    }
}
