@extends('layouts.app')
@section('title', 'Админ-панель')

@section('content')
<div class="mx-auto max-w-5xl p-6">
    <h1 class="text-3xl font-bold">Админ-панель</h1>
    <<div class="mt-6 flex gap-3">
    <a href="{{ route('admin.classes.index') }}" class="btn btn-primary">Управление занятиями</a>
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Бронирования</a>
</div>
</div>
@endsection