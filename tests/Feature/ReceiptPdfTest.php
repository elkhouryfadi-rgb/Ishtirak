<?php

use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\Payment;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\Billing\BillingService;
use Illuminate\Support\Str;

function rcBill(): Bill
{
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000', 'lbp_rate' => '89500']);
    $period->tariffRates()->create(['amperage' => 10, 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00']);

    $route = ReadingRoute::create(['name' => 'Route A']);
    Subscriber::create([
        'route_id' => $route->id, 'full_name' => 'Fixed Subscriber', 'building' => 'B1',
        'billing_type' => 'fixed', 'amperage' => 10,
    ]);

    app(BillingService::class)->generate($period, User::factory()->create());

    return Bill::firstOrFail();
}

function rcPay(Bill $bill, string $amount): Payment
{
    return Payment::create([
        'client_uuid' => (string) Str::uuid(),
        'bill_id' => $bill->id,
        'collector_id' => User::factory()->create()->id,
        'amount' => $amount,
        'paid_at' => now(),
    ]);
}

it('streams a PDF receipt to owner, office staff and collectors', function (string $role) {
    $payment = rcPay(rcBill(), '30.00');

    $this->actingAs(userWithRole($role))
        ->get(route('receipts.pdf', $payment))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
})->with(['owner', 'office_staff', 'collector']);

it('sends guests to the login page and refuses readers', function () {
    $payment = rcPay(rcBill(), '30.00');

    $this->get(route('receipts.pdf', $payment))->assertRedirect(route('login'));
    $this->actingAs(userWithRole('reader'))->get(route('receipts.pdf', $payment))->assertForbidden();
});

it('shows the balance left after each payment', function () {
    $bill = rcBill();             // 45.00
    $first = rcPay($bill, '30.00');
    $second = rcPay($bill, '15.00');

    expect($first->balanceAfter())->toBe('15.00')
        ->and($second->balanceAfter())->toBe('0.00');
});

it('formats the receipt number and the LBP equivalent', function () {
    $payment = rcPay(rcBill(), '30.00');

    // 30.00 x 89,500 = 2,685,000
    expect($payment->number())->toBe(sprintf('R-%05d', $payment->id))
        ->and($payment->amountInLbp())->toBe('2,685,000');
});
