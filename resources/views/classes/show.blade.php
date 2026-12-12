@extends('layouts.app')
@section('title', $yogaClass->title)
@section('description', \Illuminate\Support\Str::limit($yogaClass->description, 150))

@section('content')
<div class="mx-auto max-w-5xl p-6">
    <a href="{{ route('classes.index') }}" class="link text-sm">{{ __('← Kõik tunnid') }}</a>

    <div class="mt-4 grid gap-8 md:grid-cols-2">
        <div class="aspect-[4/3] overflow-hidden rounded-box bg-base-300 grid place-items-center">
            @if ($yogaClass->imageUrl())
                <img src="{{ $yogaClass->imageUrl() }}" alt="{{ $yogaClass->title }}" class="h-full w-full object-cover">
            @else
                <span class="text-6xl" aria-hidden="true">🧘</span>
            @endif
        </div>

        <div>
            <h1 class="text-4xl font-bold">{{ $yogaClass->title }}</h1>
            <div class="mt-3 flex flex-wrap gap-2">
                <span class="badge badge-secondary">{{ $yogaClass->levelLabel() }}</span>
                <span class="badge badge-outline">{{ __(':minutes min', ['minutes' => $yogaClass->duration]) }}</span>
            </div>
            <p class="mt-4 text-2xl font-semibold text-primary">{{ number_format($yogaClass->price, 2) }} €</p>
            <p class="mt-4 whitespace-pre-line">{{ $yogaClass->description }}</p>
            <p class="mt-4 text-sm">{{ __('Juhendaja') }}: <strong>{{ $yogaClass->instructor->name }}</strong> ({{ $yogaClass->instructor->specialization }})</p>
        </div>
    </div>

    <h2 class="mt-10 text-2xl font-bold">{{ __('Lähimad seansid') }}</h2>

    @if ($schedules->isEmpty())
        <p class="mt-3">{{ __('Seansse pole veel.') }}</p>
    @else
        <ul class="mt-4 divide-y divide-base-300 rounded-box bg-base-200">
            @foreach ($schedules as $schedule)
                @php($left = max(0, $schedule->capacity - $schedule->taken_count))
                <li class="flex items-center justify-between gap-4 p-4">
                    <span>{{ $schedule->starts_at->format('d.m.Y, H:i') }}</span>
                    <span class="flex items-center gap-3">
                        <span class="badge {{ $left > 0 ? 'badge-success' : 'badge-error' }}">
                            {{ $left > 0 ? __('Vabu kohti: :count', ['count' => $left]) : __('Kohti pole') }}
                        </span>
                        @if ($left > 0)
                            @auth
                                <form method="POST" action="{{ route('booking.store') }}">
                                    @csrf
                                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                    <button class="btn btn-primary btn-sm">{{ __('Broneeri') }}</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">{{ __('Logi sisse, et broneerida') }}</a>
                            @endauth
                        @endif
                    </span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection