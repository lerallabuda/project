<?php

use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

function futureSchedule(int $capacity = 5): Schedule
{
    return Schedule::factory()->create(['starts_at' => now()->addDays(2), 'capacity' => $capacity]);
}

it('redirects guests from the booking page', function () {
    $this->get('/booking')->assertRedirect(route('login'));
    $this->post('/booking', ['schedule_id' => 1])->assertRedirect(route('login'));
});

it('books a seat and sends a confirmation email', function () {
    Mail::fake();
    $user = User::factory()->create();
    $schedule = futureSchedule();

    $this->actingAs($user)
        ->post('/booking', ['schedule_id' => $schedule->id])
        ->assertRedirect(route('account'));

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'schedule_id' => $schedule->id,
        'status' => 'confirmed',
    ]);
    Mail::assertSent(BookingConfirmed::class, fn ($m) => $m->hasTo($user->email));
});

it('prevents booking the same session twice', function () {
    $user = User::factory()->create();
    $schedule = futureSchedule();

    $this->actingAs($user)->post('/booking', ['schedule_id' => $schedule->id]);
    $this->actingAs($user)->post('/booking', ['schedule_id' => $schedule->id])
        ->assertSessionHasErrors('schedule_id');

    expect(Booking::count())->toBe(1);
});

it('prevents exceeding the capacity', function () {
    $schedule = futureSchedule(capacity: 1);
    Booking::factory()->create(['schedule_id' => $schedule->id]);

    $this->actingAs(User::factory()->create())
        ->post('/booking', ['schedule_id' => $schedule->id])
        ->assertSessionHasErrors('schedule_id');

    expect(Booking::count())->toBe(1);
});

it('refuses to book a session that already started', function () {
    $schedule = Schedule::factory()->create(['starts_at' => now()->subHour()]);

    $this->actingAs(User::factory()->create())
        ->post('/booking', ['schedule_id' => $schedule->id])
        ->assertSessionHasErrors('schedule_id');

    expect(Booking::count())->toBe(0);
});

it('rejects a non-existent schedule', function () {
    $this->actingAs(User::factory()->create())
        ->post('/booking', ['schedule_id' => 9999])
        ->assertSessionHasErrors('schedule_id');
});

it('lets a user cancel their own booking', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->create(['user_id' => $user->id, 'schedule_id' => futureSchedule()->id]);

    $this->actingAs($user)->patch("/bookings/{$booking->id}/cancel")->assertRedirect();

    expect($booking->fresh()->status)->toBe('cancelled');
});

it('forbids cancelling someone else\'s booking', function () {
    $booking = Booking::factory()->create(['schedule_id' => futureSchedule()->id]);

    $this->actingAs(User::factory()->create())
        ->patch("/bookings/{$booking->id}/cancel")
        ->assertForbidden();

    expect($booking->fresh()->status)->toBe('confirmed');
});

it('forbids a user from cancelling after the session started', function () {
    $user = User::factory()->create();
    $schedule = Schedule::factory()->create(['starts_at' => now()->subHour()]);
    $booking = Booking::factory()->create(['user_id' => $user->id, 'schedule_id' => $schedule->id]);

    $this->actingAs($user)->patch("/bookings/{$booking->id}/cancel")->assertForbidden();
});

it('lets an admin cancel any booking', function () {
    $booking = Booking::factory()->create(['schedule_id' => futureSchedule()->id]);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/cancel")->assertRedirect();

    expect($booking->fresh()->status)->toBe('cancelled');
});

it('reactivates a cancelled booking instead of creating a duplicate', function () {
    $user = User::factory()->create();
    $schedule = futureSchedule();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'schedule_id' => $schedule->id,
        'status' => 'cancelled',
    ]);

    $this->actingAs($user)->post('/booking', ['schedule_id' => $schedule->id])
        ->assertSessionHasNoErrors();

    expect(Booking::count())->toBe(1)
        ->and($booking->fresh()->status)->toBe('confirmed');
});

it('frees the seat after a cancellation', function () {
    $schedule = futureSchedule(capacity: 1);
    Booking::factory()->create(['schedule_id' => $schedule->id, 'status' => 'cancelled']);

    $this->actingAs(User::factory()->create())
        ->post('/booking', ['schedule_id' => $schedule->id])
        ->assertSessionHasNoErrors();

    expect(Booking::where('status', 'confirmed')->count())->toBe(1);
});

it('shows the user their bookings', function () {
    $user = User::factory()->create();
    $schedule = futureSchedule();
    Booking::factory()->create(['user_id' => $user->id, 'schedule_id' => $schedule->id]);

    $this->actingAs($user)->get('/account')
        ->assertOk()
        ->assertSee($schedule->yogaClass->title);
});

it('shows bookings to admins only', function () {
    Booking::factory()->create(['schedule_id' => futureSchedule()->id]);

    $this->actingAs(User::factory()->create())->get('/admin/bookings')->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/bookings')->assertOk();
});
