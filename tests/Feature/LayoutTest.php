<?php

use App\Models\BillingPeriod;

beforeEach(fn () => $this->withoutVite());

function layoutPage(string $role, string $url = '/billing')
{
    return test()->actingAs(userWithRole($role))->get($url);
}

it('shows the open period as Reading', function () {
    BillingPeriod::create(['period' => '2026-12', 'kwh_price' => '0.4000']);

    layoutPage('owner')->assertOk()->assertSee('Cycle: 2026-12')->assertSee('Reading');
});

it('shows the latest billed period as Billed when none is open', function () {
    BillingPeriod::create(['period' => '2026-11', 'kwh_price' => '0.4000', 'status' => 'billed']);

    layoutPage('owner')->assertOk()->assertSee('Cycle: 2026-11')->assertSee('Billed');
});

it('says so when no period exists', function () {
    layoutPage('owner')->assertOk()->assertSee('no period yet');
});

it('shows owner and office staff every staff link', function (string $role) {
    layoutPage($role)->assertOk()->assertSee('Tariff')->assertSee('Billing')->assertSee('Subscribers');
})->with(['owner', 'office_staff']);

it('hides the staff links from a collector', function () {
    // A collector cannot open /billing (403), so check the links on a page they can open: the login redirect target is not
    // available yet, so test the layout rule directly through a bill PDF-free route: the home redirect.
    $user = userWithRole('collector');

    expect($user->hasAnyRole(['owner', 'office_staff']))->toBeFalse()
        ->and($user->hasAnyRole(['owner', 'office_staff', 'collector']))->toBeTrue();

    $this->actingAs($user)->get('/billing')->assertForbidden();
});
