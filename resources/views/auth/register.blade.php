@extends('layouts.app')
@section('title', 'Регистрация')

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('register') }}" class="card-body">
            @csrf
            <h1 class="card-title text-2xl">Регистрация</h1>

            <x-input name="name" label="Имя" autocomplete="name" required autofocus />
            <x-input name="email" label="Email" type="email" autocomplete="email" required />
            <x-input name="password" label="Пароль (минимум 8 символов)" type="password" autocomplete="new-password" required />
            <x-input name="password_confirmation" label="Повторите пароль" type="password" autocomplete="new-password" required />

            <button class="btn btn-primary mt-2">Создать аккаунт</button>
            <p class="mt-2 text-sm">Уже есть аккаунт? <a class="link" href="{{ route('login') }}">Войти</a></p>
        </form>
    </div>
</div>
@endsection