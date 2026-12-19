<?php

use App\Models\BillingPeriod;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\Billing\BillingService;

function bulkBills(): array
{
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000']);
    $period->tariffRates()->create(['amperage' => 10, 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00']);

    $a = ReadingRoute::create(['name' => 'Route A']);
    $b = ReadingRoute::create(['name' => 'Route B']);

    foreach ([[$a, 'One'], [$a, 'Two'], [$b, 'Three']] as [$route, $name]) {
        Subscriber::create([
            'route_id' => $route->id, 'full_name' => "Fixed {$name}", 'building' => 'B1',
            'billing_type' => 'fixed', 'amperage' => 10,
        ]);
    }

    app(BillingService::class)->generate($period, User::factory()->create());

    return [$period, $a, $b];
}

it('prints every bill of the month in one PDF', function () {
    [$period] = bulkBills();

    $this->actingAs(userWithRole('collector'))
        ->get(route('bills.period-pdf', $period))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('can print one route only', function () {
    [$period, $routeA] = bulkBills();

    $this->actingAs(userWithRole('collector'))
        ->get(route('bills.period-pdf', [$period, 'route' => $routeA->id]))
        ->assertOk();
});

it('returns 404 when the route has no bills', function () {
    [$period] = bulkBills();

    $this->actingAs(userWithRole('collector'))
        ->get(route('bills.period-pdf', [$period, 'route' => 9999]))
        ->assertNotFound();
});
