<?php

use App\Livewire\TariffForm;
use App\Models\AuditLog;
use App\Models\BillingPeriod;
use App\Models\User;
use Livewire\Livewire;

beforeEach(fn () => $this->actingAs(User::factory()->create()));

it('creates a period with its rates and writes an audit log', function () {
    Livewire::test(TariffForm::class)
        ->set('period', '2026-12')
        ->set('kwhPrice', '0.4000')
        ->set('lbpRate', '89500')
        ->set('rates', [
            ['amperage' => '5', 'metered_fixed_fee' => '5.00', 'fixed_flat_amount' => '25.00'],
            ['amperage' => '10', 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00'],
        ])
        ->call('save')
        ->assertHasNoErrors();

    $period = BillingPeriod::first();

    expect($period->period)->toBe('2026-12')
        ->and($period->kwh_price)->toBe('0.4000')
        ->and($period->tariffRates)->toHaveCount(2)
        ->and(AuditLog::where('action', 'tariff.updated')->count())->toBe(1);
});

it('rejects a price of zero and duplicate amperages', function () {
    Livewire::test(TariffForm::class)
        ->set('period', '2026-12')
        ->set('kwhPrice', '0')
        ->set('rates', [
            ['amperage' => '5', 'metered_fixed_fee' => '5.00', 'fixed_flat_amount' => '25.00'],
            ['amperage' => '5', 'metered_fixed_fee' => '8.00', 'fixed_flat_amount' => '45.00'],
        ])
        ->call('save')
        ->assertHasErrors(['kwhPrice', 'rates.0.amperage']);

    expect(BillingPeriod::count())->toBe(0);
});

it('refuses to change a billed period', function () {
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000', 'status' => 'billed']);

    Livewire::test(TariffForm::class)
        ->set('periodId', $period->id)
        ->set('period', '2026-12')
        ->set('kwhPrice', '0.9000')
        ->set('rates', [['amperage' => '5', 'metered_fixed_fee' => '5.00', 'fixed_flat_amount' => '25.00']])
        ->call('save')
        ->assertHasErrors('period');

    expect($period->fresh()->kwh_price)->toBe('0.4000');
});
