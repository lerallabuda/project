@extends('layouts.app')
@section('title', __('Parooli taastamine'))

@section('content')
<div class="mx-auto max-w-md p-6">
    <div class="card bg-base-200 shadow">
        <form method="POST" action="{{ route('password.email') }}" data-validate class="card-body">
            @csrf
            <h1 class="card-title text-2xl">{{ __('Parooli taastamine') }}</h1>
            <p class="text-sm">{{ __('Sisesta oma e-post, saadame sulle parooli lähtestamise lingi.') }}</p>
            <x-input name="email" :label="__('E-post')" type="email" autocomplete="email" required autofocus />
            <button class="btn btn-primary mt-2">{{ __('Saada link') }}</button>
            <a class="link text-sm" href="{{ route('login') }}">{{ __('Tagasi sisselogimise juurde') }}</a>
        </form>
    </div>
</div>
@endsection