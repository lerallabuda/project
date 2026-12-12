@extends('layouts.app')
@section('title', __('Haldus'))

@section('content')
@php
    $cards = [
        ['label' => __('Kasutajaid'), 'value' => $stats['users']],
        ['label' => __('Tunde'), 'value' => $stats['classes']],
        ['label' => __('Tulevasi seansse'), 'value' => $stats['upcoming']],
        ['label' => __('Aktiivseid broneeringuid'), 'value' => $stats['bookings']],
        ['label' => __('Uusi sõnumeid'), 'value' => $stats['messages']],
    ];
@endphp
<div class="mx-auto max-w-6xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Ülevaade') }}</h1>

    <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-5">
        @foreach ($cards as $card)
            <div class="rounded-box bg-base-200 p-4 shadow">
                <div class="text-sm opacity-70">{{ $card['label'] }}</div>
                <div class="text-3xl font-bold text-primary">{{ $card['value'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-box bg-base-200 p-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold">{{ __('Viimased broneeringud') }}</h2>
                <a href="{{ route('admin.bookings.index') }}" class="link text-sm">{{ __('Vaata kõiki') }}</a>
            </div>
            <ul class="mt-3 divide-y divide-base-300">
                @forelse ($latestBookings as $booking)
                    <li class="py-2 text-sm">
                        <strong>{{ $booking->user->name }}</strong> — {{ $booking->schedule->yogaClass->title }}
                        <span class="block opacity-70">{{ $booking->schedule->starts_at->format('d.m.Y, H:i') }}</span>
                    </li>
                @empty
                    <li class="py-2 text-sm">{{ __('Broneeringuid pole.') }}</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-box bg-base-200 p-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold">{{ __('Viimased sõnumid') }}</h2>
                <a href="{{ route('admin.messages.index') }}" class="link text-sm">{{ __('Vaata kõiki') }}</a>
            </div>
            <ul class="mt-3 divide-y divide-base-300">
                @forelse ($latestMessages as $msg)
                    <li class="py-2 text-sm">
                        <a href="{{ route('admin.messages.show', $msg) }}" class="link">{{ $msg->subject }}</a>
                        <span class="block opacity-70">{{ $msg->name }} · {{ $msg->statusLabel() }}</span>
                    </li>
                @empty
                    <li class="py-2 text-sm">{{ __('Sõnumeid pole.') }}</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="mt-6 rounded-box bg-base-200 p-4">
        <h2 class="text-xl font-semibold">{{ __('Populaarsemad tunnid') }}</h2>
        <ul class="mt-3 divide-y divide-base-300">
            @foreach ($popular as $class)
                <li class="flex justify-between py-2 text-sm">
                    <span>{{ $class->title }}</span>
                    <span class="badge badge-secondary">{{ __('Broneeringuid: :count', ['count' => $class->bookings_total]) }}</span>
                </li>
            @endforeach
        </ul>
    </section>
</div>
@endsection