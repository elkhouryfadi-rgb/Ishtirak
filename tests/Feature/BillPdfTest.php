<?php

use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\Billing\BillingService;

function pdfBill(): Bill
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

it('streams a PDF for a bill to owner, office staff and collectors', function (string $role) {
    $bill = pdfBill();

    $this->actingAs(userWithRole($role))
        ->get(route('bills.pdf', $bill))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
})->with(['owner', 'office_staff', 'collector']);

it('sends guests to the login page and refuses readers', function () {
    $bill = pdfBill();

    $this->get(route('bills.pdf', $bill))->assertRedirect(route('login'));
    $this->actingAs(userWithRole('reader'))->get(route('bills.pdf', $bill))->assertForbidden();
});

it('computes the LBP equivalent rounded to the nearest 1,000', function () {
    // 45.00 x 89,500 = 4,027,500 -> 4,028,000
    expect(pdfBill()->remainingInLbp())->toBe('4,028,000');
});
