<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        api: __DIR__.'/../routes/api.php'
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);

        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
        $middleware->api(append: [\App\Http\Middleware\SetApiLocale::class]);

        $middleware->redirectUsersTo(fn(\Illuminate\Http\Request $request) =>
            $request->user()?->isAdmin() ? route('admin.dashboard') : route('account'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(\Illuminate\Http\Request $request, \Throwable $e) => $request->is('api/*') || $request->expectsJson()
        );
    })->create();
