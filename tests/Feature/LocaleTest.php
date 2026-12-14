<?php

use App\Models\User;

it('is Estonian by default', function () {
    $this->get('/')->assertOk()->assertSee('Leia oma tasakaal');
});

it('stores the chosen language in the session', function () {
    $this->get('/lang/ru')->assertRedirect()->assertSessionHas('locale', 'ru');
});

it('renders the site in Russian and English', function () {
    $this->withSession(['locale' => 'ru'])->get('/')->assertSee('Найди свой баланс');
    $this->withSession(['locale' => 'en'])->get('/')->assertSee('Find your balance');
});

it('rejects unknown languages', function () {
    $this->get('/lang/xx')->assertNotFound();
});

it('shows a booking button on the home page to logged-in users', function () {
    $this->actingAs(User::factory()->create())
        ->get('/')
        ->assertSee(route('booking.create'))
        ->assertDontSee(route('register'));
});

it('sends logged-in users away from the guest pages', function () {
    $this->actingAs(User::factory()->create())->get('/register')->assertRedirect(route('account'));
    $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/login')->assertRedirect(route('admin.dashboard'));
});
