<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="zenco">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zen Co.') — Yoga Studio</title>
    <meta name="description" content="@yield('description', 'Zen Co. — студия йоги и осознанного движения.')">
    <script>
        try {
            const t = localStorage.getItem('theme');
            if (t) document.documentElement.setAttribute('data-theme', t);
        } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-100 text-base-content flex flex-col">
    <a href="#main" class="sr-only focus:not-sr-only btn btn-primary">Перейти к содержимому</a>

    <header class="navbar bg-base-200 px-4 lg:px-8">
        <div class="navbar-start">
            <div class="dropdown lg:hidden">
                <button class="btn btn-ghost btn-square" aria-label="Открыть меню">☰</button>
                <ul class="menu dropdown-content bg-base-200 rounded-box z-10 mt-3 w-52 p-2 shadow">
                    <li><a href="{{ route('home') }}">Главная</a></li>
                    <li><a href="{{ route('classes.index') }}">Занятия</a></li>
                    <li><a href="{{ route('booking.create') }}">Записаться</a></li>
                </ul>
            </div>
            <a href="{{ route('home') }}" class="text-xl font-semibold text-primary">Zen Co.</a>
        </div>

        <nav class="navbar-center hidden lg:flex" aria-label="Основная навигация">
            <ul class="menu menu-horizontal">
                <li><a href="{{ route('home') }}">Главная</a></li>
                <li><a href="{{ route('classes.index') }}">Занятия</a></li>
                <li><a href="{{ route('booking.create') }}">Записаться</a></li>
            </ul>
        </nav>

        <div class="navbar-end gap-2">
            <button id="theme-toggle" class="btn btn-ghost btn-circle" aria-label="Сменить тему">◐</button>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">Админка</a>
                @endif
                <a href="{{ route('account') }}" class="btn btn-ghost">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">Войти</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Регистрация</a>
            @endauth
        </div>
    </header>

    @if (session('status'))
        <div role="status" class="alert alert-success mx-auto mt-4 max-w-3xl">{{ session('status') }}</div>
    @endif
    @if ($errors->has('schedule_id'))
    <div role="alert" class="alert alert-error mx-auto mt-4 max-w-3xl">{{ $errors->first('schedule_id') }}</div>
    @endif

    <main id="main" class="flex-1">@yield('content')</main>

    <footer class="footer footer-center bg-neutral text-neutral-content p-6">
        <p>© {{ date('Y') }} Zen Co. Все права защищены.</p>
    </footer>
</body>
</html>