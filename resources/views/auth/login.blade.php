@extends('layouts.app')
@section('title', __('Sisselogimine'))

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('login') }}" data-validate class="card-body">
            @csrf
            <h1 class="card-title text-2xl">{{ __('Sisselogimine') }}</h1>

            <x-input name="email" :label="__('E-post')" type="email" autocomplete="email" required autofocus />
            <x-input name="password" :label="__('Parool')" type="password" autocomplete="current-password" required />

            <label class="label cursor-pointer justify-start gap-2">
                <input type="checkbox" name="remember" class="checkbox checkbox-sm"> {{ __('Jäta mind meelde') }}
            </label>

            <button class="btn btn-primary mt-2">{{ __('Logi sisse') }}</button>

            <div class="mt-2 flex justify-between text-sm">
                <a class="link" href="{{ route('password.request') }}">{{ __('Unustasid parooli?') }}</a>
                <a class="link" href="{{ route('register') }}">{{ __('Registreeru') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection