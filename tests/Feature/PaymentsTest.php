<?php

use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\Payment;
use App\Models\PaymentSubmission;
use App\Models\ReadingRoute;
use App\Models\Subscriber;

beforeEach(fn () => $this->withoutVite());

/** A billed period with one fixed-amperage bill of $50 (+ $10 carried from last month). */
function billToPay(array $overrides = []): Bill
{
    $period = BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000', 'status' => 'billed', 'billed_at' => now()]);
    $route = ReadingRoute::create(['name' => 'Route A - Test']);
    $subscriber = Subscriber::create([
        'route_id' => $route->id, 'full_name' => 'Rita Haddad', 'building' => 'Bldg 5',
        'phone' => '70112334', 'billing_type' => 'fixed', 'amperage' => 10,
    ]);

    return Bill::create(array_merge([
        'subscriber_id' => $subscriber->id, 'billing_period_id' => $period->id, 'billing_type' => 'fixed',
        'amperage' => 10, 'energy_charge' => '0.00', 'fixed_charge' => '50.00', 'carried_balance' => '10.00',
        'total_due' => '60.00',
    ], $overrides));
}

it('gives every new bill a link code for the subscriber pay page', function () {
    $bill = billToPay();

    expect($bill->public_code)->not->toBeEmpty()
        ->and($bill->base)->toBe(50.0)
        ->and($bill->arrears)->toBe(10.0)
        ->and($bill->left)->toBe(60.0);
});

it('lets a collector record a cash payment and updates the bill', function () {
    $bill = billToPay();
    $collector = userWithRole('collector');

    $this->actingAs($collector)
        ->post(route('payments.store', $bill), ['amount' => '20', 'type' => 'cash'])
        ->assertRedirect();

    $payment = Payment::sole();
    expect($payment->method)->toBe('cash')
        ->and($payment->collector_id)->toBe($collector->id)
        ->and($payment->receipt_no)->toBe($payment->number());

    $bill->refresh();
    expect($bill->status)->toBe('partially_paid')
        ->and((string) $bill->amount_paid)->toBe('20.00')
        ->and($bill->fresh()->left)->toBe(40.0);
});

it('marks the bill paid when the full amount is recorded', function () {
    $bill = billToPay();

    $this->actingAs(userWithRole('owner'))
        ->post(route('payments.store', $bill), ['amount' => '60', 'type' => 'transfer', 'provider' => 'whish', 'reference' => 'WH12345']);

    expect($bill->fresh()->status)->toBe('paid');
});

it('refuses more than what is left', function () {
    $bill = billToPay();

    $this->actingAs(userWithRole('collector'))
        ->post(route('payments.store', $bill), ['amount' => '61', 'type' => 'cash'])
        ->assertSessionHasErrors('amount');

    expect(Payment::count())->toBe(0);
});

it('does not take payments on a carried-over bill', function () {
    $bill = billToPay(['status' => 'carried_over']);

    expect($bill->left)->toBe(0.0);

    $this->actingAs(userWithRole('collector'))
        ->get(route('payments.create', $bill))
        ->assertRedirect(route('payments.index'));
});

it('lets a subscriber report a transfer, and the owner confirm it', function () {
    $bill = billToPay();

    $this->get(route('pay.show', $bill->public_code))->assertOk()->assertSee('Rita Haddad');

    $this->post(route('pay.store', $bill->public_code), ['provider' => 'omt', 'reference' => 'OMT998877', 'amount' => '60'])
        ->assertRedirect(route('pay.show', $bill->public_code));

    $submission = PaymentSubmission::sole();
    expect($submission->payment_status)->toBe('pending');

    $this->actingAs(userWithRole('owner'))
        ->post(route('payments.confirm', $submission))
        ->assertRedirect();

    expect($submission->fresh()->payment_status)->toBe('approved')
        ->and(Payment::sole()->method)->toBe('omt')
        ->and($bill->fresh()->status)->toBe('paid');
});

it('refuses the same transfer number twice', function () {
    $bill = billToPay();
    PaymentSubmission::create(['bill_id' => $bill->id, 'method' => 'whish', 'transaction_id' => 'WH1', 'amount' => 10, 'payment_status' => 'rejected']);

    $this->post(route('pay.store', $bill->public_code), ['provider' => 'whish', 'reference' => 'WH1', 'amount' => '10'])
        ->assertSessionHasErrors('reference');
});

it('shows the payments pages to owner, office staff and collector', function (string $role) {
    billToPay();

    $this->actingAs(userWithRole($role))->get('/payments')->assertOk()->assertSee('Rita Haddad');
})->with(['owner', 'office_staff', 'collector']);

it('shows the dashboard to owner and office staff only', function () {
    billToPay();

    $this->actingAs(userWithRole('owner'))->get('/dashboard')->assertOk();
    $this->actingAs(userWithRole('office_staff'))->get('/dashboard')->assertOk();
    $this->actingAs(userWithRole('collector'))->get('/dashboard')->assertForbidden();
    $this->actingAs(userWithRole('reader'))->get('/payments')->assertForbidden();
});

it('opens the subscribers and routes pages for owner and office staff', function (string $role) {
    $this->actingAs(userWithRole($role))->get('/customers')->assertOk();
    $this->actingAs(userWithRole($role))->get('/routes')->assertOk();
})->with(['owner', 'office_staff']);

it('opens the reader app for readers only', function () {
    $this->actingAs(userWithRole('reader'))->get('/reader')->assertOk();
    $this->actingAs(userWithRole('office_staff'))->get('/reader')->assertForbidden();
});
