<?php

use App\Models\ContactMessage;
use App\Models\Instructor;
use App\Models\User;
use App\Models\YogaClass;

function newAdmin(): User
{
    return User::factory()->create(['role' => 'admin']);
}

it('shows the dashboard to admins only', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->actingAs(newAdmin())->get('/admin')->assertOk()->assertSee('Ülevaade');
});

it('keeps every admin section away from regular users', function () {
    $user = User::factory()->create();

    foreach (['/admin/messages', '/admin/users', '/admin/instructors', '/admin/bookings', '/admin/classes'] as $url) {
        $this->actingAs($user)->get($url)->assertForbidden();
    }
});

it('marks a new message as read when an admin opens it', function () {
    $message = ContactMessage::factory()->create(['status' => 'new']);

    $this->actingAs(newAdmin())->get("/admin/messages/{$message->id}")->assertOk();

    expect($message->fresh()->status)->toBe('read');
});

it('lets an admin change a message status', function () {
    $message = ContactMessage::factory()->create();

    $this->actingAs(newAdmin())
        ->patch("/admin/messages/{$message->id}", ['status' => 'replied'])
        ->assertRedirect();

    expect($message->fresh()->status)->toBe('replied');
});

it('rejects an unknown message status', function () {
    $message = ContactMessage::factory()->create();

    $this->actingAs(newAdmin())
        ->patch("/admin/messages/{$message->id}", ['status' => 'hacked'])
        ->assertSessionHasErrors('status');
});

it('creates an instructor with a selected gallery photo', function () {
    $photo = config('instructor_photos')[0];

    $this->actingAs(newAdmin())
        ->post('/admin/instructors', [
            'name' => 'Test Juhendaja',
            'specialization' => 'Yin',
            'bio' => 'Lühike elulugu.',
            'photo' => $photo,
        ])
        ->assertRedirect(route('admin.instructors.index'));

    $instructor = Instructor::where('name', 'Test Juhendaja')
        ->firstOrFail();

    expect($instructor->photo)->toBe($photo);
});

it('rejects a photo that is not in the instructor gallery', function () {
    $this->actingAs(newAdmin())
        ->post('/admin/instructors', [
            'name' => 'Test Juhendaja',
            'specialization' => 'Yin',
            'bio' => 'Lühike elulugu.',
            'photo' => 'images/not-approved.webp',
        ])
        ->assertSessionHasErrors('photo');

    expect(Instructor::count())->toBe(0);
});

it('refuses to delete an instructor who still has classes', function () {
    $class = YogaClass::factory()->create();

    $this->actingAs(newAdmin())
        ->delete("/admin/instructors/{$class->instructor_id}")
        ->assertSessionHasErrors('general');

    expect(Instructor::count())->toBe(1);
});

it('lets an admin promote a user', function () {
    $user = User::factory()->create();

    $this->actingAs(newAdmin())->patch("/admin/users/{$user->id}", ['role' => 'admin'])->assertRedirect();

    expect($user->fresh()->role)->toBe('admin');
});

it('rejects an invalid role', function () {
    $user = User::factory()->create();

    $this->actingAs(newAdmin())
        ->patch("/admin/users/{$user->id}", ['role' => 'superuser'])
        ->assertSessionHasErrors('role');
});

it('stops an admin from demoting or deleting themselves', function () {
    $admin = newAdmin();

    $this->actingAs($admin)->patch("/admin/users/{$admin->id}", ['role' => 'user'])
        ->assertSessionHasErrors('general');
    $this->actingAs($admin)->delete("/admin/users/{$admin->id}")
        ->assertSessionHasErrors('general');

    expect($admin->fresh()->role)->toBe('admin');
});
