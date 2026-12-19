<?php

use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\User;
use App\Services\Billing\BillingService;
use Database\Seeders\AcceptanceTestSeeder;

/**
 * Answer key in whole cents, using integer math only (no floats, no brick/math).
 * energy = kWh x price, rounded half-up to the cent.
 * kWh in tenths (c10) x price in ten-thousandths (p4) = cents x 1000, so add 500 and divide by 1000.
 *
 * @return array<string, string> subscriber name => expected total_due, e.g. "53.00"
 */
function accAnswerKey(string $price): array
{
    $p4 = (int) str_replace('.', '', $price);   // '0.4050' -> 4050
    $key = [];

    foreach (range(1, 300) as $i) {
        $amperage = $i % 2 === 0 ? 10 : 5;

        if ($i % 15 === 0) {                                    // fixed plan: flat amount
            $cents = $amperage === 10 ? 4500 : 2500;
        } else {                                                // metered: energy + monthly fee
            $c10 = AcceptanceTestSeeder::consumptionTenths($i);
            $cents = intdiv($c10 * $p4 + 500, 1000) + ($amperage === 10 ? 800 : 500);
        }

        $key[sprintf('Test Subscriber %03d', $i)] = sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }

    return $key;
}

it('matches the answer key for all 300 bills', function (string $price) {
    (new AcceptanceTestSeeder)->run($price);

    $period = BillingPeriod::open()->firstOrFail();
    $summary = app(BillingService::class)->generate($period, User::role('owner')->firstOrFail());

    expect($summary['bills_created'])->toBe(300)
        ->and($summary['skipped_missing_reading'])->toBe(0);

    $key = accAnswerKey($price);
    $wrong = [];

    foreach (Bill::with('subscriber')->get() as $bill) {
        $expected = $key[$bill->subscriber->full_name];
        if ($bill->total_due !== $expected) {
            $wrong[$bill->subscriber->full_name] = "{$bill->total_due} (expected {$expected})";
        }
    }

    expect($wrong)->toBe([]);                                    // 300 / 300, 0 errors

    $sumOfKey = array_sum(array_map(fn ($v) => (int) round($v * 100), $key));
    expect((int) round((float) $summary['total_billed'] * 100))->toBe($sumOfKey);
})->with(['0.4000', '0.4050', '0.6500']);   // PRD price, a rounding stress price, and the owner's real price

it('rolls back completely when something fails mid-run, then succeeds on rerun', function () {
    (new AcceptanceTestSeeder)->run('0.4000');
    $period = BillingPeriod::open()->firstOrFail();
    $owner = User::role('owner')->firstOrFail();

    $created = 0;
    Bill::creating(function () use (&$created) {
        if (++$created === 150) {
            throw new RuntimeException('simulated failure');
        }
    });

    try {
        app(BillingService::class)->generate($period, $owner);
        $this->fail('The simulated failure should have stopped the run');
    } catch (RuntimeException $e) {
        expect($e->getMessage())->toBe('simulated failure');
    } finally {
        Bill::flushEventListeners();
    }

    expect(Bill::count())->toBe(0)
        ->and($period->fresh()->status)->toBe('open');

    $summary = app(BillingService::class)->generate($period->fresh(), $owner);

    expect($summary['bills_created'])->toBe(300)
        ->and(Bill::count())->toBe(300);
});
