@extends('layouts.app')
@section('title', 'Запись на занятие')

@section('content')
<div class="mx-auto max-w-2xl p-6">
    <h1 class="text-3xl font-bold">Запись на занятие</h1>

    <form method="GET" action="{{ route('booking.create') }}" class="mt-6 flex items-end gap-3">
        <div class="fieldset flex-1">
            <label for="class" class="label">1. Выберите занятие</label>
            <select id="class" name="class" class="select w-full">
                <option value="">— выберите —</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected($selected?->id === $class->id)>
                        {{ $class->title }} ({{ $class->instructor->name }})
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-secondary">Показать сеансы</button>
    </form>

    @if ($selected)
        <form method="POST" action="{{ route('booking.store') }}" class="mt-8">
            @csrf
            <fieldset>
                <legend class="label">2. Выберите дату и время</legend>

                @if ($schedules->isEmpty())
                    <p class="mt-2">Для этого занятия пока нет сеансов.</p>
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
                                    <span class="badge badge-info">Вы записаны</span>
                                @elseif ($left === 0)
                                    <span class="badge badge-error">Мест нет</span>
                                @else
                                    <span class="badge badge-success">Мест: {{ $left }}</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                    <button class="btn btn-primary mt-6">Записаться</button>
                @endif
            </fieldset>
        </form>
    @endif
</div>
@endsection