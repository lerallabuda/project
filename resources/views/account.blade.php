@extends('layouts.app')
@section('title', 'Мой аккаунт')

@section('content')
<div class="mx-auto max-w-3xl p-6">
    <h1 class="text-3xl font-bold">Привет, {{ auth()->user()->name }}!</h1>
    <p class="mt-2">Здесь появятся ваши бронирования.</p>
</div>
@endsection