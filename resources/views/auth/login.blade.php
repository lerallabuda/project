@extends('layouts.app')
@section('title', 'Вход')

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('login') }}" class="card-body">
            @csrf
            <h1 class="card-title text-2xl">Вход</h1>

            <x-input name="email" label="Email" type="email" autocomplete="email" required autofocus />
            <x-input name="password" label="Пароль" type="password" autocomplete="current-password" required />

            <label class="label cursor-pointer justify-start gap-2">
                <input type="checkbox" name="remember" class="checkbox checkbox-sm"> Запомнить меня
            </label>

            <button class="btn btn-primary mt-2">Войти</button>

            <div class="mt-2 flex justify-between text-sm">
                <a class="link" href="{{ route('password.request') }}">Забыли пароль?</a>
                <a class="link" href="{{ route('register') }}">Регистрация</a>
            </div>
        </form>
    </div>
</div>
@endsection