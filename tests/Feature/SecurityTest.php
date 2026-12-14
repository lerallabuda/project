<?php

use App\Models\ContactMessage;
use App\Models\User;

it('sends security headers on pages and on the API', function () {
    $this->get('/')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

    $this->getJson('/api/classes')->assertHeader('X-Content-Type-Options', 'nosniff');
});

it('escapes html in contact messages shown to admins', function () {
    $message = ContactMessage::factory()->create(['message' => '<script>alert(1)</script>']);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get("/admin/messages/{$message->id}")
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false);
});

it('ignores the role field on mass assignment', function () {
    $user = User::create([
        'name' => 'Mallory',
        'email' => 'mallory@example.com',
        'password' => 'secret-pass-1',
        'role' => 'admin',
    ]);

    expect($user->fresh()->role)->toBe('user');
});
