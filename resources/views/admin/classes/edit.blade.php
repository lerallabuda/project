@extends('layouts.app')
@section('title', __('Tunni muutmine'))

@section('content')
<div class="mx-auto max-w-2xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Muutmine: :title', ['title' => $yogaClass->title]) }}</h1>

    <form method="POST" action="{{ route('admin.classes.update', $yogaClass) }}" enctype="multipart/form-data" class="mt-6 space-y-2">
        @csrf @method('PUT')
        @include('admin.classes._form')
        <div class="flex gap-2 pt-2">
            <button class="btn btn-primary">{{ __('Salvesta') }}</button>
            <a href="{{ route('admin.classes.index') }}" class="btn btn-ghost">{{ __('Tagasi nimekirja') }}</a>
        </div>
    </form>

    <h2 class="mt-12 text-2xl font-bold">{{ __('Ajakava') }}</h2>

    @error('schedule')
        <div role="alert" class="alert alert-error mt-3">{{ $message }}</div>
    @enderror

    <ul class="mt-4 divide-y divide-base-300 rounded-box bg-base-200">
        @forelse ($yogaClass->schedules as $schedule)
            <li class="flex items-center justify-between gap-3 p-3">
                <span>{{ $schedule->starts_at->format('d.m.Y, H:i') }}</span>
                <span class="text-sm">{{ __('Broneeritud: :taken / :capacity', ['taken' => $schedule->taken_count, 'capacity' => $schedule->capacity]) }}</span>
                <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}"
                      onsubmit="return confirm(@js(__('Kustuta seanss?')))">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-error">{{ __('Kustuta') }}</button>
                </form>
            </li>
        @empty
            <li class="p-3">{{ __('Seansse pole veel.') }}</li>
        @endforelse
    </ul>

    <form method="POST" action="{{ route('admin.classes.schedules.store', $yogaClass) }}" class="mt-6 grid gap-3 sm:grid-cols-3 sm:items-end">
        @csrf
        <x-input name="starts_at" :label="__('Kuupäev ja kellaaeg')" type="datetime-local" required />
        <x-input name="capacity" :label="__('Kohti')" type="number" :value="12" required />
        <button class="btn btn-secondary">{{ __('Lisa seanss') }}</button>
    </form>
</div>
@endsection