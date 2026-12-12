@extends('layouts.app')
@section('title', 'Новое занятие')

@section('content')
<div class="mx-auto max-w-2xl p-6">
    <h1 class="text-3xl font-bold">Новое занятие</h1>
    <form method="POST" action="{{ route('admin.classes.store') }}" enctype="multipart/form-data" class="mt-6 space-y-2">
        @csrf
        @include('admin.classes._form')
        <div class="flex gap-2 pt-2">
            <button class="btn btn-primary">Создать</button>
            <a href="{{ route('admin.classes.index') }}" class="btn btn-ghost">Отмена</a>
        </div>
    </form>
</div>
@endsection