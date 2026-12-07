@extends('layouts.app')
@section('title', 'Восстановление пароля')

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('password.email') }}" class="card-body">
            @csrf
            <h1 class="card-title text-2xl">Восстановление пароля</h1>
            <p class="text-sm">Укажите email, и мы отправим ссылку для сброса пароля.</p>
            <x-input name="email" label="Email" type="email" autocomplete="email" required autofocus />
            <button class="btn btn-primary mt-2">Отправить ссылку</button>
            <a class="link text-sm" href="{{ route('login') }}">Назад ко входу</a>
        </form>
    </div>
</div>
@endsection