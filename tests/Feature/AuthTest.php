<?php

use App\Models\User;

beforeEach(fn () => $this->withoutVite());

it('redirects guests to the login page', function (string $url) {
    $this->get($url)->assertRedirect(route('login'));
})->with(['/', '/tariff', '/billing']);

it('lets owner and office staff open the tariff and billing screens', function (string $role) {
    $user = userWithRole($role);

    $this->actingAs($user)->get('/tariff')->assertOk();
    $this->actingAs($user)->get('/billing')->assertOk();
})->with(['owner', 'office_staff']);

it('refuses readers and collectors on the owner screens', function (string $role, string $url) {
    $this->actingAs(userWithRole($role))->get($url)->assertForbidden();
})->with([['reader', '/tariff'], ['reader', '/billing'], ['collector', '/tariff'], ['collector', '/billing']]);

it('sends office staff home to billing', function () {
    $this->actingAs(userWithRole('office_staff'))->get('/')->assertRedirect(route('billing.index'));
});

it('logs a user in', function () {
    $user = User::factory()->create(['email' => 'a@test.test', 'password' => 'secret-pass']);

    $this->post('/login', ['email' => 'a@test.test', 'password' => 'secret-pass'])->assertRedirect('/');

    $this->assertAuthenticatedAs($user);
});

it('rejects a wrong password and a disabled account', function () {
    $user = User::factory()->create(['email' => 'a@test.test', 'password' => 'secret-pass']);

    $this->post('/login', ['email' => 'a@test.test', 'password' => 'wrong'])->assertSessionHasErrors('email');
    $this->assertGuest();

    $user->update(['is_active' => false]);

    $this->post('/login', ['email' => 'a@test.test', 'password' => 'secret-pass'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('blocks login after 5 failed attempts', function () {
    User::factory()->create(['email' => 'a@test.test', 'password' => 'secret-pass']);

    foreach (range(1, 5) as $ignored) {
        $this->post('/login', ['email' => 'a@test.test', 'password' => 'wrong']);
    }

    $this->post('/login', ['email' => 'a@test.test', 'password' => 'secret-pass'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('ends the session of a user who is disabled while logged in', function () {
    $user = userWithRole('owner');
    $user->update(['is_active' => false]);

    $this->actingAs($user)->get('/billing')->assertRedirect(route('login'));
    $this->assertGuest();
});

it('logs out', function () {
    $this->actingAs(userWithRole('owner'))->post('/logout')->assertRedirect(route('login'));

    $this->assertGuest();
});
