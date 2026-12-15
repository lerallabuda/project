@extends('layouts.app')
@section('title', __('Uus parool'))

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('password.update') }}" data-validate class="card-body">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <h1 class="card-title text-2xl">{{ __('Uus parool') }}</h1>
            <x-input name="email" :label="__('E-post')" type="email" :value="$email" autocomplete="email" required />
            <x-input name="password" :label="__('Uus parool')" type="password" autocomplete="new-password" required minlength="8"/>
            <x-input name="password_confirmation" :label="__('Korda parooli')" type="password" autocomplete="new-password" required />
            <button class="btn btn-primary mt-2">{{ __('Salvesta parool') }}</button>
        </form>
    </div>
</div>
@endsection