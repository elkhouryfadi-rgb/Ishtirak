<?php

namespace App\Services\Billing;

use App\Exceptions\BillingException;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\Reading;
use App\Models\Subscriber;
use App\Models\User;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\DB;

class BillingService
{
    public function __construct(private readonly BillCalculator $calculator) {}

    /**
     * Generate every bill for a period in ONE transaction (all or nothing).
     *
     * @return array{period: string, bills_created: int, skipped_missing_reading: int, total_billed: string, currency: string}
     *
     * @throws BillingException PERIOD_ALREADY_BILLED | MISSING_TARIFF | MISSING_READINGS
     */

    /**
     * Read-only summary shown before the run (no data is changed).
     *
     * @return array{subscribers: int, metered: int, readings_in: int, flagged: int, billable: int, missing_tariff: list<int>, missing_readings: array<int, string>}
     */
    public function preview(BillingPeriod $period): array
    {
        $subscribers = Subscriber::orderBy('id')->get();
        $rates = $period->tariffRates()->pluck('amperage');
        $readings = Reading::where('billing_period_id', $period->id)->get()->keyBy('subscriber_id');

        $missingReadings = $subscribers
            ->filter(fn (Subscriber $s) => $s->isMetered() && ! $readings->has($s->id))
            ->pluck('full_name', 'id')
            ->all();

        return [
            'subscribers' => $subscribers->count(),
            'metered' => $subscribers->filter(fn (Subscriber $s) => $s->isMetered())->count(),
            'readings_in' => $readings->count(),
            'flagged' => $readings->where('is_flagged', true)->count(),
            'billable' => $subscribers->count() - count($missingReadings),
            'missing_tariff' => $subscribers->pluck('amperage')->unique()
                ->reject(fn ($amp) => $rates->contains($amp))->sort()->values()->all(),
            'missing_readings' => $missingReadings,
        ];
    }

    public function generate(BillingPeriod $period, User $actor, bool $confirmMissing = false): array
    {
        return DB::transaction(function () use ($period, $actor, $confirmMissing) {
            // Lock the period row and re-check its status: a second click waits, then sees "billed".
            $period = BillingPeriod::whereKey($period->id)->lockForUpdate()->firstOrFail();

            if (! $period->isOpen()) {
                throw BillingException::alreadyBilled($period->period);
            }

            $rates = $period->tariffRates()->get()->keyBy('amperage');
            $subscribers = Subscriber::orderBy('id')->get();

            $missingTariff = $subscribers->pluck('amperage')->unique()
                ->reject(fn ($amp) => $rates->has($amp))->sort()->values()->all();
            if ($missingTariff) {
                throw BillingException::missingTariff($missingTariff);
            }

            $readings = Reading::where('billing_period_id', $period->id)->get()->keyBy('subscriber_id');

            $missing = $subscribers->filter(fn (Subscriber $s) => $s->isMetered() && ! $readings->has($s->id));
            if ($missing->isNotEmpty() && ! $confirmMissing) {
                throw BillingException::missingReadings($missing->pluck('full_name', 'id')->all());
            }

            // One open bill per subscriber: its remainder moves into the new bill.
            $openBills = Bill::whereIn('status', ['unpaid', 'partially_paid'])->get()->keyBy('subscriber_id');

            $created = 0;
            $total = BigDecimal::zero();

            foreach ($subscribers as $subscriber) {
                $rate = $rates[$subscriber->amperage];
                $previous = $openBills->get($subscriber->id);
                $carried = $previous ? $previous->remaining() : '0.00';

                if ($subscriber->isMetered()) {
                    $reading = $readings->get($subscriber->id);
                    if (! $reading) {
                        continue; // skipped with confirmation; its old bill stays open
                    }

                    $amounts = $this->calculator->metered(
                        $reading->consumption_kwh, $period->kwh_price, $rate->metered_fixed_fee, $carried
                    );
                    $extra = [
                        'reading_id' => $reading->id,
                        'consumption_kwh' => $reading->consumption_kwh,
                        'kwh_price' => $period->kwh_price,
                    ];
                } else {
                    $amounts = $this->calculator->fixed($rate->fixed_flat_amount, $carried);
                    $extra = [];
                }

                $bill = Bill::create([
                    'subscriber_id' => $subscriber->id,
                    'billing_period_id' => $period->id,
                    'billing_type' => $subscriber->billing_type,
                    'amperage' => $subscriber->amperage,
                    'amount_paid' => '0.00',
                    'status' => 'unpaid',
                    ...$amounts,
                    ...$extra,
                ]);

                if ($previous) {
                    $previous->update(['status' => 'carried_over', 'carried_into_bill_id' => $bill->id]);
                }

                $total = $total->plus($amounts['total_due']);
                $created++;
            }

            $period->update(['status' => 'billed', 'billed_at' => now(), 'billed_by' => $actor->id]);

            $summary = [
                'period' => $period->period,
                'bills_created' => $created,
                'skipped_missing_reading' => $missing->count(),
                'total_billed' => (string) $total->toScale(2, RoundingMode::HalfUp),
                'currency' => $period->currency,
            ];

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'bills.generated',
                'auditable_type' => BillingPeriod::class,
                'auditable_id' => $period->id,
                'new_values' => $summary,
            ]);

            return $summary;
        });
    }
}
