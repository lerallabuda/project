<?php

use App\Models\Booking;
use App\Models\Instructor;
use App\Models\Schedule;
use App\Models\User;
use App\Models\YogaClass;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function adminUser(): User
{
    return User::factory()->create(['role' => 'admin']);
}

function classPayload(Instructor $instructor, array $override = []): array
{
    return array_merge([
        'instructor_id' => $instructor->id,
        'title' => 'Test Flow',
        'description' => 'Описание занятия',
        'level' => 'beginner',
        'duration' => 60,
        'price' => 15.50,
    ], $override);
}

it('filters the catalog by level', function () {
    YogaClass::factory()->create(['title' => 'Alpha Flow', 'level' => 'beginner']);
    YogaClass::factory()->create(['title' => 'Beta Power', 'level' => 'advanced']);

    $this->get('/classes?level=advanced')
        ->assertOk()
        ->assertSee('Beta Power')
        ->assertDontSee('Alpha Flow');
});

it('searches the catalog by title', function () {
    YogaClass::factory()->create(['title' => 'Moonlight Yin']);
    YogaClass::factory()->create(['title' => 'Sunrise Hatha']);

    $this->get('/classes?q=Moonlight')
        ->assertOk()
        ->assertSee('Moonlight Yin')
        ->assertDontSee('Sunrise Hatha');
});

it('rejects an invalid sort value', function () {
    $this->get('/classes?sort=DROP+TABLE')->assertSessionHasErrors('sort');
});

it('shows free seats on the class page', function () {
    $class = YogaClass::factory()->create();
    $schedule = Schedule::factory()->create(['class_id' => $class->id, 'capacity' => 5]);
    Booking::factory()->create(['schedule_id' => $schedule->id]);

    $this->get("/classes/{$class->id}")->assertOk()->assertSee('Vabu kohti: 4');
});

it('blocks guests and regular users from admin classes', function () {
    $this->get('/admin/classes')->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get('/admin/classes')->assertForbidden();
});

it('creates a class with an image', function () {
    Storage::fake('public');
    $instructor = Instructor::factory()->create();

    $this->actingAs(adminUser())
        ->post('/admin/classes', classPayload($instructor, [
            'image' => UploadedFile::fake()->image('photo.jpg', 800, 600),
        ]))
        ->assertRedirect(route('admin.classes.index'));

    $class = YogaClass::where('title', 'Test Flow')->firstOrFail();
    Storage::disk('public')->assertExists($class->image);
});

it('rejects a non-image upload', function () {
    Storage::fake('public');
    $instructor = Instructor::factory()->create();

    $this->actingAs(adminUser())
        ->post('/admin/classes', classPayload($instructor, [
            'image' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
        ]))
        ->assertSessionHasErrors('image');

    expect(YogaClass::count())->toBe(0);
});

it('replaces the image on update and removes the old file', function () {
    Storage::fake('public');
    $instructor = Instructor::factory()->create();
    $admin = adminUser();

    $this->actingAs($admin)->post('/admin/classes', classPayload($instructor, [
        'image' => UploadedFile::fake()->image('a.jpg'),
    ]));
    $class = YogaClass::firstOrFail();
    $oldPath = $class->image;

    $this->actingAs($admin)->put("/admin/classes/{$class->id}", classPayload($instructor, [
        'title' => 'Renamed',
        'image' => UploadedFile::fake()->image('b.jpg'),
    ]))->assertRedirect();

    $class->refresh();
    expect($class->title)->toBe('Renamed');
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($class->image);
});

it('deletes a class together with its image', function () {
    Storage::fake('public');
    $instructor = Instructor::factory()->create();
    $admin = adminUser();

    $this->actingAs($admin)->post('/admin/classes', classPayload($instructor, [
        'image' => UploadedFile::fake()->image('a.jpg'),
    ]));
    $class = YogaClass::firstOrFail();
    $path = $class->image;

    $this->actingAs($admin)->delete("/admin/classes/{$class->id}")->assertRedirect();

    expect(YogaClass::count())->toBe(0);
    Storage::disk('public')->assertMissing($path);
});

it('adds a schedule slot', function () {
    $class = YogaClass::factory()->create();

    $this->actingAs(adminUser())
        ->post("/admin/classes/{$class->id}/schedules", [
            'starts_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'capacity' => 10,
        ])->assertRedirect();

    expect($class->schedules()->count())->toBe(1);
});

it('refuses to delete a schedule that has bookings', function () {
    $schedule = Schedule::factory()->create();
    Booking::factory()->create(['schedule_id' => $schedule->id]);

    $this->actingAs(adminUser())
        ->delete("/admin/schedules/{$schedule->id}")
        ->assertSessionHasErrors('schedule');

    expect(Schedule::count())->toBe(1);
});
