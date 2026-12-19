<?php

use App\Exceptions\BillingException;
use App\Livewire\BillingPage;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\Billing\BillAdjustmentService;
use App\Services\Billing\BillingService;
use Livewire\Livewire;

/** One fixed 10A subscriber, billed 45.00 for 2026-12. */
function adjBill(): Bill
{
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000']);
    $period->tariffRates()->create(['amperage' => 10, 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00']);

    $route = ReadingRoute::create(['name' => 'Route A']);
    Subscriber::create([
        'route_id' => $route->id, 'full_name' => 'Fixed Subscriber', 'building' => 'B1',
        'billing_type' => 'fixed', 'amperage' => 10,
    ]);

    app(BillingService::class)->generate($period, User::factory()->create());

    return Bill::firstOrFail();
}

function adjCode(callable $fn): string
{
    try {
        $fn();
    } catch (BillingException $e) {
        return $e->errorCode;
    }

    return 'NO_EXCEPTION';
}

beforeEach(function () {
    $this->service = app(BillAdjustmentService::class);
    $this->actor = User::factory()->create();
});

it('adds a credit, lowers the total and writes an audit entry', function () {
    $bill = adjBill();

    $this->service->adjust($bill, '-5.00', 'Generator outage, 2 days', $this->actor);
    $bill = $bill->fresh();

    expect($bill->total_due)->toBe('40.00')
        ->and($bill->adjustment_total)->toBe('-5.00')
        ->and($bill->adjustments)->toHaveCount(1)
        ->and(AuditLog::where('action', 'bill.adjusted')->count())->toBe(1);
});

it('adds an extra charge', function () {
    $bill = adjBill();

    $this->service->adjust($bill, '7.50', 'Reconnection fee', $this->actor);

    expect($bill->fresh()->total_due)->toBe('52.50');
});

it('marks the bill paid when a credit covers the remainder', function () {
    $bill = adjBill();
    $bill->update(['amount_paid' => '30.00', 'status' => 'partially_paid']);

    $this->service->adjust($bill, '-15.00', 'Outage credit', $this->actor);

    expect($bill->fresh()->status)->toBe('paid')
        ->and($bill->fresh()->total_due)->toBe('30.00');
});

it('refuses a credit that would drop the total below what was already paid', function () {
    $bill = adjBill();
    $bill->update(['amount_paid' => '30.00', 'status' => 'partially_paid']);

    expect(adjCode(fn () => $this->service->adjust($bill, '-20.00', 'Too much', $this->actor)))->toBe('TOTAL_BELOW_PAID')
        ->and($bill->fresh()->total_due)->toBe('45.00');
});

it('refuses paid and carried-over bills', function (string $status) {
    $bill = adjBill();
    $bill->update(['status' => $status]);

    expect(adjCode(fn () => $this->service->adjust($bill, '-5.00', 'Late', $this->actor)))->toBe('BILL_CLOSED');
})->with(['paid', 'carried_over']);

it('rejects bad amounts', function (string $amount) {
    $bill = adjBill();

    expect(adjCode(fn () => $this->service->adjust($bill, $amount, 'Reason', $this->actor)))->toBe('INVALID_AMOUNT');
})->with(['abc', '0', '0.00', '1.234']);

it('requires a reason', function () {
    $bill = adjBill();

    expect(adjCode(fn () => $this->service->adjust($bill, '-5.00', '  ', $this->actor)))->toBe('REASON_REQUIRED');
});

it('carries the adjusted remainder into the next bill', function () {
    $dec = adjBill();
    $this->service->adjust($dec, '-5.00', 'Outage', $this->actor);          // 45.00 -> 40.00
    $dec->update(['amount_paid' => '10.00', 'status' => 'partially_paid']); // 30.00 left

    $jan = BillingPeriod::create(['period' => '2027-01', 'kwh_price' => '0.4000']);
    $jan->tariffRates()->create(['amperage' => 10, 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00']);
    app(BillingService::class)->generate($jan, $this->actor);

    $new = Bill::where('billing_period_id', $jan->id)->first();

    expect($new->carried_balance)->toBe('30.00')
        ->and($new->total_due)->toBe('75.00');
});

it('adjusts a bill from the billing screen', function () {
    $bill = adjBill();
    $this->actingAs(User::factory()->create());

    Livewire::test(BillingPage::class)
        ->call('openAdjust', $bill->id)
        ->set('adjustAmount', '-5.00')
        ->set('adjustReason', 'Generator outage, 2 days')
        ->call('saveAdjust')
        ->assertSet('adjustBillId', null)
        ->assertSet('adjustError', null)
        ->assertSee('Adjustment saved');

    expect($bill->fresh()->total_due)->toBe('40.00');
});

it('shows an error on the screen for a bad amount', function () {
    $bill = adjBill();
    $this->actingAs(User::factory()->create());

    Livewire::test(BillingPage::class)
        ->call('openAdjust', $bill->id)
        ->set('adjustAmount', 'abc')
        ->set('adjustReason', 'Reason')
        ->call('saveAdjust')
        ->assertNotSet('adjustError', null);
});
