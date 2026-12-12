<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="zenco">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zen Co.') — {{ __('Joogastuudio') }}</title>
    <meta name="description" content="@yield('description', __('Zen Co. — joogastuudio ja teadliku liikumise kodu.'))">
    <script>
        try {
            const t = localStorage.getItem('theme');
            if (t) document.documentElement.setAttribute('data-theme', t);
        } catch (e) { }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-base-100 text-base-content flex flex-col">
    <a href="#main" class="sr-only focus:not-sr-only btn btn-primary">{{ __('Jätka sisuga') }}</a>

    <header class="navbar bg-base-200 px-4 lg:px-8">
        <div class="navbar-start">
            <div class="dropdown lg:hidden">
                <button class="btn btn-ghost btn-square" aria-label="{{ __('Ava menüü') }}">☰</button>
                <ul class="menu dropdown-content bg-base-200 rounded-box z-10 mt-3 w-52 p-2 shadow">
                    <li><a href="{{ route('home') }}">{{ __('Avaleht') }}</a></li>
                    <li><a href="{{ route('classes.index') }}">{{ __('Tunnid') }}</a></li>
                    <li><a href="{{ route('booking.create') }}">{{ __('Broneeri') }}</a></li>
                    <li><a href="{{ route('contact.create') }}">{{ __('Kontakt') }}</a></li>
                </ul>
            </div>
            <a href="{{ route('home') }}" class="text-xl font-semibold text-primary">Zen Co.</a>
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
                <button class="btn btn-ghost" aria-label="{{ __('Keel') }}">🌐
                    {{ strtoupper(app()->getLocale()) }}</button>
                <ul class="menu dropdown-content bg-base-200 rounded-box z-10 mt-3 w-40 p-2 shadow">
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

    <main id="main" class="flex-1">@yield('content')</main>

    <footer class="footer footer-center bg-neutral text-neutral-content p-6">
        <p>© {{ date('Y') }} Zen Co. {{ __('Kõik õigused kaitstud.') }}</p>
    </footer>
</body>

</html>