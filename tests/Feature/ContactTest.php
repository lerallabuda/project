<?php

use App\Mail\ContactReceived;
use Illuminate\Support\Facades\Mail;

function contactPayload(array $override = []): array
{
    return array_merge([
        'name' => 'Mari Tamm',
        'email' => 'mari@example.com',
        'subject' => 'Küsimus hinnakirja kohta',
        'message' => 'Tere! Soovin teada, kas on olemas kuukaart.',
    ], $override);
}

it('shows the contact page', function () {
    $this->get('/contact')->assertOk()->assertSee('Kontakt');
});

it('stores the message and emails the studio', function () {
    Mail::fake();

    $this->post('/contact', contactPayload())
        ->assertRedirect(route('contact.create'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('contact_messages', ['email' => 'mari@example.com', 'status' => 'new']);
    Mail::assertSent(ContactReceived::class);
});

it('validates the contact form on the server', function () {
    $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    $this->post('/contact', contactPayload(['email' => 'not-an-email', 'message' => 'short']))
        ->assertSessionHasErrors(['email', 'message']);

    $this->assertDatabaseCount('contact_messages', 0);
});

it('silently drops submissions that fill the honeypot', function () {
    Mail::fake();

    $this->post('/contact', contactPayload(['website' => 'http://spam.example']))
        ->assertRedirect(route('contact.create'));

    $this->assertDatabaseCount('contact_messages', 0);
    Mail::assertNothingSent();
});
