<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->getPreferredLanguage(array_keys(config('app.locales')));
        app()->setLocale($locale ?: config('app.locale'));

        return $next($request);
    }
}
