<?php

use App\Livewire\BillingPage;
use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\Reading;
use App\Models\ReadingRoute;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\Billing\BillingService;
use Illuminate\Support\Str;
use Livewire\Livewire;

function bpSetup(bool $withReading): void
{
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000']);
    $period->tariffRates()->create(['amperage' => 5, 'metered_fixed_fee' => '5.00', 'fixed_flat_amount' => '25.00']);

    $route = ReadingRoute::create(['name' => 'Route A']);
    $sub = Subscriber::create([
        'route_id' => $route->id, 'full_name' => 'Test Subscriber 001', 'building' => 'B1',
        'billing_type' => 'metered', 'amperage' => 5, 'meter_number' => 'M-0001', 'initial_reading' => '1200.0',
    ]);

    if ($withReading) {
        Reading::create([
            'client_uuid' => (string) Str::uuid(), 'subscriber_id' => $sub->id, 'billing_period_id' => $period->id,
            'reader_id' => User::factory()->create()->id,
            'previous_value' => '1200.0', 'current_value' => '1320.0', 'consumption_kwh' => '120.0',
        ]);
    }
}

beforeEach(fn () => $this->actingAs(User::factory()->create()));

it('generates bills and shows the summary', function () {
    bpSetup(withReading: true);

    Livewire::test(BillingPage::class)
        ->assertSee('Generate 1 bills')
        ->call('generate')
        ->assertSet('summary.bills_created', 1)
        ->assertSet('error', null)
        ->assertSee('53.00');

    expect(Bill::first()->total_due)->toBe('53.00');
});

it('blocks the run until missing readings are confirmed', function () {
    bpSetup(withReading: false);

    $page = Livewire::test(BillingPage::class)
        ->assertSee('Test Subscriber 001')
        ->call('generate');

    expect($page->get('error'))->toContain('no reading')
        ->and(Bill::count())->toBe(0);

    $page->call('generate', true)->assertSet('summary.skipped_missing_reading', 1);
});

it('refuses to run when there is no open period', function () {
    Livewire::test(BillingPage::class)
        ->call('generate')
        ->assertSet('summary', null);
});

it('pages through all bills and filters by name', function () {
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000']);
    $period->tariffRates()->create(['amperage' => 5, 'metered_fixed_fee' => '5.00', 'fixed_flat_amount' => '25.00']);
    $route = ReadingRoute::create(['name' => 'Route A']);

    foreach (range(1, 60) as $i) {
        Subscriber::create([
            'route_id' => $route->id, 'full_name' => sprintf('Fixed %03d', $i), 'building' => 'B1',
            'billing_type' => 'fixed', 'amperage' => 5,
        ]);
    }
    app(BillingService::class)->generate($period, User::factory()->create());

    Livewire::test(BillingPage::class)
        ->assertSee('Fixed 001')
        ->assertDontSee('Fixed 060')              // page 1 shows 50 bills
        ->call('nextPage')
        ->assertSee('Fixed 060')
        ->assertDontSee('Fixed 001')
        ->set('search', 'Fixed 042')
        ->assertSee('Fixed 042')
        ->assertDontSee('Fixed 060')
        ->assertSet('billPage', 1);               // changing the search goes back to page 1
});
