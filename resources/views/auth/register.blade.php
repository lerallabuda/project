@extends('layouts.app')
@section('title', __('Registreerimine'))

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('register') }}" data-validate class="card-body">
            @csrf
            <h1 class="card-title text-2xl">{{ __('Registreerimine') }}</h1>

            <x-input name="name" :label="__('Nimi')" autocomplete="name" required autofocus />
            <x-input name="email" :label="__('E-post')" type="email" autocomplete="email" required />
            <x-input name="password" :label="__('Parool (vähemalt 8 märki)')" type="password" autocomplete="new-password" required minlength="8"/>
            <x-input name="password_confirmation" :label="__('Korda parooli')" type="password" autocomplete="new-password" required />

            <button class="btn btn-primary mt-2">{{ __('Loo konto') }}</button>
            <p class="mt-2 text-sm">{{ __('On juba konto?') }} <a class="link" href="{{ route('login') }}">{{ __('Logi sisse') }}</a></p>
        </form>
    </div>
</div>
@endsection