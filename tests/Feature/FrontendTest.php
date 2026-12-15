<?php

use App\Models\Instructor;
use App\Models\User;
use App\Models\YogaClass;

it('shows classes and instructors on the home page', function () {
    YogaClass::factory()->create(['title' => 'Sunrise Flow']);
    Instructor::factory()->create(['name' => 'Test Teacher']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Sunrise Flow')
        ->assertSee('Test Teacher')
        ->assertSee('data-carousel', false);
});

it('renders SEO meta tags', function () {
    $this->get('/classes')
        ->assertSee('rel="canonical"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('name="description"', false)
        ->assertSee('rel="manifest"', false);
});

it('sends a content security policy', function () {
    $csp = $this->get('/')->headers->get('Content-Security-Policy');

    expect($csp)->toContain("script-src 'self'")
        ->and($csp)->toContain("object-src 'none'");
});

it('has no inline event handlers that the CSP would block', function () {
    YogaClass::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/admin/classes')
        ->assertOk()
        ->assertSee('data-confirm=', false)
        ->assertDontSee('onsubmit=', false);

    $this->get('/')->assertDontSee('onclick=', false);
});

it('serves a sitemap with class pages', function () {
    $class = YogaClass::factory()->create();

    $response = $this->get('/sitemap.xml')->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('xml');
    $response->assertSee(route('classes.show', $class), false);
});

it('ships a web app manifest, service worker and offline page', function () {
    $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);

    expect($manifest['display'])->toBe('standalone')
        ->and($manifest['icons'])->not->toBeEmpty()
        ->and(file_exists(public_path('sw.js')))->toBeTrue()
        ->and(file_exists(public_path('offline.html')))->toBeTrue();
});
