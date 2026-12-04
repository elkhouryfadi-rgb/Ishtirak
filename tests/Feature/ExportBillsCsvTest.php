<?php

use App\Models\BillingPeriod;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\Billing\BillingService;

it('exports one row per bill with the inputs Excel needs', function () {
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000']);
    $period->tariffRates()->create(['amperage' => 10, 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00']);

    $route = ReadingRoute::create(['name' => 'Route A']);
    Subscriber::create([
        'route_id' => $route->id, 'full_name' => 'Fixed Subscriber', 'building' => 'B1',
        'billing_type' => 'fixed', 'amperage' => 10,
    ]);
    app(BillingService::class)->generate($period, User::factory()->create());

    $path = sys_get_temp_dir().'/ishtirak-export-test.csv';
    $this->artisan('billing:export', ['period' => '2026-12', '--path' => $path])->assertExitCode(0);

    $lines = file($path, FILE_IGNORE_NEW_LINES);
    unlink($path);

    expect($lines)->toHaveCount(2)                       // header + 1 bill
        ->and($lines[1])->toContain('Fixed Subscriber')->toContain('45.00');
});

it('fails clearly for an unknown period', function () {
    $this->artisan('billing:export', ['period' => '1999-01'])->assertExitCode(1);
});
