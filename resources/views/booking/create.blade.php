@extends('layouts.app')
@section('title', __('Broneeri tund'))

@section('content')
<div class="mx-auto max-w-2xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Broneeri tund') }}</h1>

    <form method="GET" action="{{ route('booking.create') }}" class="mt-6 flex items-end gap-3">
        <div class="fieldset flex-1">
            <label for="class" class="label">{{ __('1. Vali tund') }}</label>
            <select id="class" name="class" class="select w-full">
                <option value="">{{ __('— vali —') }}</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected($selected?->id === $class->id)>
                        {{ $class->title }} ({{ $class->instructor->name }})
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-secondary">{{ __('Näita seansse') }}</button>
    </form>

    @if ($selected)
        <form method="POST" action="{{ route('booking.store') }}" class="mt-8">
            @csrf
            <fieldset>
                <legend class="label">{{ __('2. Vali kuupäev ja kellaaeg') }}</legend>

                @if ($schedules->isEmpty())
                    <p class="mt-2">{{ __('Sellel tunnil pole veel seansse.') }}</p>
                @else
                    <div class="mt-2 space-y-2">
                        @foreach ($schedules as $schedule)
                            @php
                                $left = max(0, $schedule->capacity - $schedule->taken_count);
                                $mine = in_array($schedule->id, $bookedIds, true);
                                $disabled = $left === 0 || $mine;
                            @endphp
                            <label class="flex cursor-pointer items-center justify-between rounded-box bg-base-200 p-4 {{ $disabled ? 'opacity-60' : '' }}">
                                <span class="flex items-center gap-3">
                                    <input type="radio" name="schedule_id" value="{{ $schedule->id }}"
                                           class="radio radio-primary" @disabled($disabled) required>
                                    {{ $schedule->starts_at->format('d.m.Y, H:i') }}
                                </span>
                                @if ($mine)
                                    <span class="badge badge-info">{{ __('Oled registreeritud') }}</span>
                                @elseif ($left === 0)
                                    <span class="badge badge-error">{{ __('Kohti pole') }}</span>
                                @else
                                    <span class="badge badge-success">{{ __('Vabu kohti: :count', ['count' => $left]) }}</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                    <button class="btn btn-primary mt-6">{{ __('Broneeri') }}</button>
                @endif
            </fieldset>
        </form>
    @endif
</div>
@endsection