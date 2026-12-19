<?php

use App\Exceptions\BillingException;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\Reading;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\Billing\BillingService;
use Illuminate\Support\Str;

function bsPeriod(string $period = '2026-12'): BillingPeriod
{
    $p = BillingPeriod::create(['period' => $period, 'kwh_price' => '0.4000']);
    $p->tariffRates()->createMany([
        ['amperage' => 5, 'metered_fixed_fee' => '5.00', 'fixed_flat_amount' => '25.00'],
        ['amperage' => 10, 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00'],
    ]);

    return $p;
}

function bsMetered(string $meter, int $amp = 5): Subscriber
{
    $route = ReadingRoute::firstOrCreate(['name' => 'Route A']);

    return Subscriber::create([
        'route_id' => $route->id, 'full_name' => "Sub {$meter}", 'building' => 'B1',
        'billing_type' => 'metered', 'amperage' => $amp, 'meter_number' => $meter, 'initial_reading' => '1200.0',
    ]);
}

function bsFixed(int $amp = 10): Subscriber
{
    $route = ReadingRoute::firstOrCreate(['name' => 'Route A']);

    return Subscriber::create([
        'route_id' => $route->id, 'full_name' => "Fixed {$amp}A", 'building' => 'B1',
        'billing_type' => 'fixed', 'amperage' => $amp,
    ]);
}

function bsReading(Subscriber $s, BillingPeriod $p, string $prev, string $curr, string $kwh): Reading
{
    return Reading::create([
        'client_uuid' => (string) Str::uuid(), 'subscriber_id' => $s->id, 'billing_period_id' => $p->id,
        'reader_id' => User::factory()->create()->id,
        'previous_value' => $prev, 'current_value' => $curr, 'consumption_kwh' => $kwh,
    ]);
}

beforeEach(function () {
    $this->service = app(BillingService::class);
    $this->owner = User::factory()->create();
});

it('generates metered and fixed bills and locks the period', function () {
    $period = bsPeriod();
    $metered = bsMetered('M-0042');
    bsFixed(10);
    bsReading($metered, $period, '1200.0', '1320.0', '120.0');

    $summary = $this->service->generate($period, $this->owner);

    expect($summary['bills_created'])->toBe(2)
        ->and($summary['total_billed'])->toBe('98.00')
        ->and(Bill::where('subscriber_id', $metered->id)->first()->total_due)->toBe('53.00')
        ->and(Bill::where('billing_type', 'fixed')->first()->total_due)->toBe('45.00')
        ->and($period->fresh()->status)->toBe('billed')
        ->and(AuditLog::where('action', 'bills.generated')->count())->toBe(1);
});

it('refuses a second run on the same period', function () {
    $period = bsPeriod();
    bsFixed(10);
    $this->service->generate($period, $this->owner);

    try {
        $this->service->generate($period, $this->owner);
        $this->fail('Second run should have been refused');
    } catch (BillingException $e) {
        expect($e->errorCode)->toBe('PERIOD_ALREADY_BILLED');
    }

    expect(Bill::count())->toBe(1);
});

it('carries an unpaid remainder into the next period', function () {
    $dec = bsPeriod('2026-12');
    $sub = bsMetered('M-0042');
    bsReading($sub, $dec, '1200.0', '1320.0', '120.0');
    $this->service->generate($dec, $this->owner);

    $old = Bill::first();
    $old->update(['amount_paid' => '30.00', 'status' => 'partially_paid']);

    $jan = bsPeriod('2027-01');
    bsReading($sub, $jan, '1320.0', '1420.0', '100.0');
    $this->service->generate($jan, $this->owner);

    $new = Bill::where('billing_period_id', $jan->id)->first();

    expect($new->carried_balance)->toBe('23.00')
        ->and($new->total_due)->toBe('68.00')          // 100 x 0.40 + 5.00 + 23.00
        ->and($old->fresh()->status)->toBe('carried_over')
        ->and($old->fresh()->carried_into_bill_id)->toBe($new->id);
});

it('creates nothing when an amperage has no tariff rate', function () {
    $period = bsPeriod();
    bsFixed(15); // no 15A rate

    try {
        $this->service->generate($period, $this->owner);
        $this->fail('Should have thrown MISSING_TARIFF');
    } catch (BillingException $e) {
        expect($e->errorCode)->toBe('MISSING_TARIFF');
    }

    expect(Bill::count())->toBe(0)->and($period->fresh()->status)->toBe('open');
});

it('asks for confirmation when readings are missing, then skips them', function () {
    $period = bsPeriod();
    $read = bsMetered('M-0001');
    bsMetered('M-0002'); // no reading
    bsReading($read, $period, '1200.0', '1300.0', '100.0');

    try {
        $this->service->generate($period, $this->owner);
        $this->fail('Should have thrown MISSING_READINGS');
    } catch (BillingException $e) {
        expect($e->errorCode)->toBe('MISSING_READINGS');
    }
    expect(Bill::count())->toBe(0);

    $summary = $this->service->generate($period, $this->owner, confirmMissing: true);

    expect($summary['bills_created'])->toBe(1)->and($summary['skipped_missing_reading'])->toBe(1);
});
