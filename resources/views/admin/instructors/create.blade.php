@extends('layouts.app')
@section('title', __('Uus juhendaja'))

@section('content')
<div class="mx-auto max-w-2xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Uus juhendaja') }}</h1>
    <form method="POST" action="{{ route('admin.instructors.store') }}" enctype="multipart/form-data" class="mt-6 space-y-2">
        @csrf
        @include('admin.instructors._form')
        <div class="flex gap-2 pt-2">
            <button class="btn btn-primary">{{ __('Loo') }}</button>
            <a href="{{ route('admin.instructors.index') }}" class="btn btn-ghost">{{ __('Loobu') }}</a>
        </div>
    </form>
</div>
@endsection