<?php

use App\Models\User;

it('promotes an existing user to admin', function () {
    $user = User::factory()->create();

    $this->artisan('zenco:admin', ['email' => $user->email])->assertSuccessful();

    expect($user->fresh()->role)->toBe('admin');
});

it('keeps a single admin with --only', function () {
    $old = User::factory()->create(['role' => 'admin']);
    $new = User::factory()->create();

    $this->artisan('zenco:admin', ['email' => $new->email, '--only' => true])->assertSuccessful();

    expect($old->fresh()->role)->toBe('user')
        ->and($new->fresh()->role)->toBe('admin');
});

it('rejects an invalid email', function () {
    $this->artisan('zenco:admin', ['email' => 'not-an-email'])->assertFailed();
});
