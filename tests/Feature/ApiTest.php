<?php

use App\Mail\BookingConfirmed;
use App\Mail\ContactReceived;
use App\Models\Booking;
use App\Models\Instructor;
use App\Models\Schedule;
use App\Models\User;
use App\Models\YogaClass;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;

function apiFutureSchedule(int $capacity = 5): Schedule
{
    return Schedule::factory()->create(['starts_at' => now()->addDays(2), 'capacity' => $capacity]);
}

it('lists classes with pagination metadata', function () {
    YogaClass::factory()->count(3)->create();

    $this->getJson('/api/classes?per_page=2')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.total', 3)
        ->assertJsonStructure([
            'data' => [['id', 'title', 'level', 'price', 'instructor' => ['id', 'name']]],
            'links',
            'meta',
        ]);
});

it('filters classes by level', function () {
    YogaClass::factory()->create(['title' => 'Alpha Flow', 'level' => 'beginner']);
    YogaClass::factory()->create(['title' => 'Beta Power', 'level' => 'advanced']);

    $this->getJson('/api/classes?level=advanced')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Beta Power');
});

it('rejects an invalid sort value with 422', function () {
    $this->getJson('/api/classes?sort=DROP')->assertStatus(422)->assertJsonValidationErrors('sort');
});

it('shows a class with seats left per session', function () {
    $class = YogaClass::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id, 'starts_at' => now()->addDay(), 'capacity' => 5,
    ]);
    Booking::factory()->create(['schedule_id' => $schedule->id]);

    $this->getJson("/api/classes/{$class->id}")
        ->assertOk()
        ->assertJsonPath('data.schedules.0.seats_left', 4);
});

it('answers 404 in JSON for a missing class', function () {
    $this->getJson('/api/classes/9999')->assertNotFound();
});

it('registers a user and returns a token', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Api User',
        'email' => 'api@zenco.test',
        'password' => 'secret-pass-1',
        'role' => 'admin',
    ])
        ->assertCreated()
        ->assertJsonStructure(['token', 'user' => ['id', 'email', 'role']])
        ->assertJsonPath('user.role', 'user');
});

it('logs in and reads the profile with the token', function () {
    $user = User::factory()->create();

    $token = $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'password'])
        ->assertOk()
        ->json('token');

    $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('email', $user->email);
});

it('rejects a wrong password with 401', function () {
    $user = User::factory()->create();

    $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'wrong'])->assertUnauthorized();
});

it('rate limits repeated login attempts', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'wrong'])->assertUnauthorized();
    }

    $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'wrong'])->assertStatus(429);
});

it('requires a token for bookings', function () {
    $this->getJson('/api/bookings')->assertUnauthorized();
    $this->postJson('/api/bookings', ['schedule_id' => 1])->assertUnauthorized();
});

it('books a seat through the API and sends the email', function () {
    Mail::fake();
    $user = User::factory()->create();
    $schedule = apiFutureSchedule();

    Sanctum::actingAs($user);

    $this->postJson('/api/bookings', ['schedule_id' => $schedule->id])
        ->assertCreated()
        ->assertJsonPath('data.status', 'confirmed');

    Mail::assertSent(BookingConfirmed::class);
});

it('prevents double booking through the API', function () {
    Mail::fake();
    $user = User::factory()->create();
    $schedule = apiFutureSchedule();
    Sanctum::actingAs($user);

    $this->postJson('/api/bookings', ['schedule_id' => $schedule->id])->assertCreated();
    $this->postJson('/api/bookings', ['schedule_id' => $schedule->id])
        ->assertStatus(422)
        ->assertJsonValidationErrors('schedule_id');

    expect(Booking::count())->toBe(1);
});

it('prevents exceeding the capacity through the API', function () {
    $schedule = apiFutureSchedule(capacity: 1);
    Booking::factory()->create(['schedule_id' => $schedule->id]);

    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/bookings', ['schedule_id' => $schedule->id])
        ->assertStatus(422)
        ->assertJsonValidationErrors('schedule_id');
});

it('lists only my own bookings', function () {
    $me = User::factory()->create();
    Booking::factory()->create(['user_id' => $me->id, 'schedule_id' => apiFutureSchedule()->id]);
    Booking::factory()->create(['schedule_id' => apiFutureSchedule()->id]);

    Sanctum::actingAs($me);

    $this->getJson('/api/bookings')->assertOk()->assertJsonCount(1, 'data');
});

it('cancels my own booking', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->create(['user_id' => $user->id, 'schedule_id' => apiFutureSchedule()->id]);

    Sanctum::actingAs($user);

    $this->deleteJson("/api/bookings/{$booking->id}")
        ->assertOk()
        ->assertJsonPath('data.status', 'cancelled');
});

it('forbids cancelling someone else\'s booking', function () {
    $booking = Booking::factory()->create(['schedule_id' => apiFutureSchedule()->id]);

    Sanctum::actingAs(User::factory()->create());

    $this->deleteJson("/api/bookings/{$booking->id}")->assertForbidden();
    expect($booking->fresh()->status)->toBe('confirmed');
});

it('keeps the admin API away from regular users', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/admin/classes', [])->assertForbidden();
});

it('lets an admin create a class through the API', function () {
    $instructor = Instructor::factory()->create();
    Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

    $this->postJson('/api/admin/classes', [
        'instructor_id' => $instructor->id,
        'title' => 'API Flow',
        'description' => 'Created via API',
        'level' => 'beginner',
        'duration' => 60,
        'price' => 14.5,
    ])->assertCreated()->assertJsonPath('data.title', 'API Flow');
});

it('validates admin class input', function () {
    Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

    $this->postJson('/api/admin/classes', ['level' => 'god-mode'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'level', 'instructor_id']);
});

it('lets an admin delete a class through the API', function () {
    $class = YogaClass::factory()->create();
    Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

    $this->deleteJson("/api/admin/classes/{$class->id}")->assertNoContent();

    $this->assertDatabaseMissing('classes', ['id' => $class->id]);
});

it('accepts a contact message through the API', function () {
    Mail::fake();

    $this->postJson('/api/contact', [
        'name' => 'Mari Tamm',
        'email' => 'mari@example.com',
        'subject' => 'Küsimus',
        'message' => 'Tere! Soovin teada rohkem.',
    ])->assertCreated();

    $this->assertDatabaseHas('contact_messages', ['email' => 'mari@example.com']);
    Mail::assertSent(ContactReceived::class);
});

it('validates the contact API input', function () {
    $this->postJson('/api/contact', ['email' => 'bad'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
});

it('revokes the token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)->postJson('/api/auth/logout')->assertNoContent();

    expect($user->tokens()->count())->toBe(0);
});
