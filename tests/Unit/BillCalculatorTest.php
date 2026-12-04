<?php

use App\Services\Billing\BillCalculator;

beforeEach(fn () => $this->calc = new BillCalculator);

it('bills a metered subscriber: 120 kWh x 0.40 + 5.00 fee', function () {
    $bill = $this->calc->metered('120.0', '0.4000', '5.00');

    expect($bill['energy_charge'])->toBe('48.00')
        ->and($bill['total_due'])->toBe('53.00');
});

it('bills a fixed-amperage subscriber with the flat amount', function () {
    $bill = $this->calc->fixed('45.00');

    expect($bill['energy_charge'])->toBe('0.00')
        ->and($bill['total_due'])->toBe('45.00');
});

it('rounds half-up: 0.5 kWh x 0.4050 = 0.20', function () {
    expect($this->calc->metered('0.5', '0.4050', '0')['energy_charge'])->toBe('0.20');
});

it('rounds 0.005 up to 0.01, not to even', function () {
    expect($this->calc->metered('1.0', '0.0050', '0')['energy_charge'])->toBe('0.01');
});

it('adds the carried balance to the total', function () {
    $bill = $this->calc->metered('120.0', '0.4000', '5.00', '23.00');

    expect($bill['carried_balance'])->toBe('23.00')
        ->and($bill['total_due'])->toBe('76.00');
});

it('charges only the fee when consumption is zero', function () {
    expect($this->calc->metered('0.0', '0.4000', '5.00')['total_due'])->toBe('5.00');
});

it('has no floating-point drift on awkward numbers', function () {
    // 0.1 + 0.2 style problem: 3 kWh x 0.1 must be exactly 0.30
    expect($this->calc->metered('3.0', '0.1000', '0')['total_due'])->toBe('0.30');
});
