@extends('layouts.app')
@section('title', __('Juhendaja muutmine'))

@section('content')
<div class="mx-auto max-w-2xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Muutmine: :title', ['title' => $instructor->name]) }}</h1>
    <form method="POST" action="{{ route('admin.instructors.update', $instructor) }}" enctype="multipart/form-data" class="mt-6 space-y-2">
        @csrf @method('PUT')
        @include('admin.instructors._form')
        <div class="flex gap-2 pt-2">
            <button class="btn btn-primary">{{ __('Salvesta') }}</button>
            <a href="{{ route('admin.instructors.index') }}" class="btn btn-ghost">{{ __('Tagasi nimekirja') }}</a>
        </div>
    </form>
</div>
@endsection