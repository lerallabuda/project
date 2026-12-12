@extends('layouts.app')
@section('title', 'Бронирования — админка')

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <h1 class="text-3xl font-bold">Бронирования</h1>

    <div class="mt-4 join">
        <a href="{{ route('admin.bookings.index') }}" class="btn join-item {{ request('status') ? '' : 'btn-active' }}">Все</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}" class="btn join-item {{ request('status') === 'confirmed' ? 'btn-active' : '' }}">Подтверждённые</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'cancelled']) }}" class="btn join-item {{ request('status') === 'cancelled' ? 'btn-active' : '' }}">Отменённые</a>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="table bg-base-200">
            <thead>
                <tr><th>Пользователь</th><th>Занятие</th><th>Дата и время</th><th>Статус</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->user->name }}<br><span class="text-xs opacity-70">{{ $booking->user->email }}</span></td>
                    <td>{{ $booking->schedule->yogaClass->title }}</td>
                    <td>{{ $booking->schedule->starts_at->format('d.m.Y, H:i') }}</td>
                    <td>
                        <span class="badge {{ $booking->status === 'confirmed' ? 'badge-success' : 'badge-ghost' }}">
                            {{ $booking->status === 'confirmed' ? 'Подтверждено' : 'Отменено' }}
                        </span>
                    </td>
                    <td>
                        @can('cancel', $booking)
                            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"
                                  onsubmit="return confirm('Отменить бронирование?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-error">Отменить</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Бронирований нет.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $bookings->links() }}</div>
</div>
@endsection