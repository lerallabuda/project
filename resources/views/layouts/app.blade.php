@php
    $metaTitle = trim($__env->yieldContent('title')) ?: 'Zen Co.';
    $metaDescription = trim($__env->yieldContent('description')) ?: __('Zen Co. — joogastuudio ja teadliku liikumise kodu.');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="zenco">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle }} — {{ __('Joogastuudio') }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#9C543B">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Zen Co.">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/hero-960.webp') }}">
    <meta name="twitter:card" content="summary_large_image">

    <script src="{{ asset('theme-init.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-base-100 text-base-content"
      data-msg-required="{{ __('Kohustuslik väli.') }}"
      data-msg-email="{{ __('Sisesta korrektne e-posti aadress.') }}"
      data-msg-minlength="{{ __('Liiga lühike: vähemalt {min} märki.') }}"
      data-msg-invalid="{{ __('Kontrolli seda välja.') }}">
    <a href="#main" class="btn btn-primary sr-only focus:not-sr-only">{{ __('Jätka sisuga') }}</a>

    <header class="navbar bg-base-200 px-4 lg:px-8">
        <div class="navbar-start">
            <div class="dropdown lg:hidden">
                <button class="btn btn-ghost btn-square" aria-label="{{ __('Ava menüü') }}">☰</button>
                <ul class="menu dropdown-content z-10 mt-3 w-52 rounded-box bg-base-200 p-2 shadow">
                    <li><a href="{{ route('home') }}">{{ __('Avaleht') }}</a></li>
                    <li><a href="{{ route('classes.index') }}">{{ __('Tunnid') }}</a></li>
                    <li><a href="{{ route('booking.create') }}">{{ __('Broneeri') }}</a></li>
                    <li><a href="{{ route('contact.create') }}">{{ __('Kontakt') }}</a></li>
                </ul>
            </div>
            <a href="{{ route('home') }}" class="font-display text-2xl font-bold text-primary">Zen Co.</a>
        </div>

        <nav class="navbar-center hidden lg:flex" aria-label="{{ __('Põhinavigatsioon') }}">
            <ul class="menu menu-horizontal">
                <li><a href="{{ route('home') }}">{{ __('Avaleht') }}</a></li>
                <li><a href="{{ route('classes.index') }}">{{ __('Tunnid') }}</a></li>
                <li><a href="{{ route('booking.create') }}">{{ __('Broneeri') }}</a></li>
                <li><a href="{{ route('contact.create') }}">{{ __('Kontakt') }}</a></li>
            </ul>
        </nav>

        <div class="navbar-end gap-2">
            <button id="theme-toggle" class="btn btn-ghost btn-circle" aria-label="{{ __('Vaheta teemat') }}">◐</button>

            <div class="dropdown dropdown-end">
                <button class="btn btn-ghost" aria-label="{{ __('Keel') }}">🌐 {{ strtoupper(app()->getLocale()) }}</button>
                <ul class="menu dropdown-content z-10 mt-3 w-40 rounded-box bg-base-200 p-2 shadow">
                    @foreach (config('app.locales') as $code => $name)
                        <li>
                            <a href="{{ route('locale.switch', $code) }}" lang="{{ $code }}" hreflang="{{ $code }}"
                               @class(['menu-active' => app()->getLocale() === $code])>{{ $name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">{{ __('Haldus') }}</a>
                @endif
                <a href="{{ route('account') }}" class="btn btn-ghost hidden md:inline-flex">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline">{{ __('Logi välja') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">{{ __('Logi sisse') }}</a>
                <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Registreeru') }}</a>
            @endauth
        </div>
    </header>

    @if (request()->is('admin*'))
        @include('admin._nav')
    @endif

    @if (session('status'))
        <div role="status" class="alert alert-success mx-auto mt-4 max-w-3xl">{{ session('status') }}</div>
    @endif

    @foreach (['schedule_id', 'general'] as $key)
        @if ($errors->has($key))
            <div role="alert" class="alert alert-error mx-auto mt-4 max-w-3xl">{{ $errors->first($key) }}</div>
        @endif
    @endforeach

    <main id="main" tabindex="-1" class="flex-1">@yield('content')</main>

    <footer class="bg-neutral text-neutral-content">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-6 py-8 sm:flex-row">
            <p>© {{ date('Y') }} Zen Co. {{ __('Kõik õigused kaitstud.') }}</p>
            <nav aria-label="{{ __('Jaluse menüü') }}">
                <ul class="flex gap-6">
                    <li><a class="link link-hover" href="{{ route('classes.index') }}">{{ __('Tunnid') }}</a></li>
                    <li><a class="link link-hover" href="{{ route('contact.create') }}">{{ __('Kontakt') }}</a></li>
                </ul>
            </nav>
        </div>
    </footer>
</body>
</html>