@extends('layouts.app')
@section('title', 'Мой аккаунт')

@section('content')
<div class="mx-auto max-w-4xl p-6">
    <h1 class="text-3xl font-bold">Привет, {{ auth()->user()->name }}!</h1>

    <div class="mt-6 flex items-center justify-between">
        <h2 class="text-2xl font-semibold">Мои бронирования</h2>
        <a href="{{ route('booking.create') }}" class="btn btn-primary">Записаться</a>
    </div>

    @if ($bookings->isEmpty())
        <p class="mt-6">У вас пока нет бронирований.</p>
    @else
        <div class="mt-4 overflow-x-auto">
            <table class="table bg-base-200">
                <thead>
                    <tr><th>Занятие</th><th>Дата и время</th><th>Статус</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->schedule->yogaClass->title }}</td>
                        <td>{{ $booking->schedule->starts_at->format('d.m.Y, H:i') }}</td>
                        <td>
                            @if ($booking->status === 'confirmed')
                                <span class="badge badge-success">Подтверждено</span>
                            @else
                                <span class="badge badge-ghost">Отменено</span>
                            @endif
                        </td>
                        <td>
                            @can('cancel', $booking)
                                <form method="POST" action="{{ route('booking.cancel', $booking) }}"
                                      onsubmit="return confirm('Отменить бронирование?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline btn-error">Отменить</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection