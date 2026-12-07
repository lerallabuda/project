@extends('layouts.app')
@section('title', 'Новый пароль')

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('password.update') }}" class="card-body">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <h1 class="card-title text-2xl">Новый пароль</h1>
            <x-input name="email" label="Email" type="email" :value="$email" autocomplete="email" required />
            <x-input name="password" label="Новый пароль" type="password" autocomplete="new-password" required />
            <x-input name="password_confirmation" label="Повторите пароль" type="password" autocomplete="new-password" required />
            <button class="btn btn-primary mt-2">Сохранить пароль</button>
        </form>
    </div>
</div>
@endsection