<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function book(User $user, Schedule $schedule): Booking
    {
        try {
            return DB::transaction(function () use ($user, $schedule) {
                // на MySQL/PostgreSQL блокирует строку сеанса; на SQLite защищает IMMEDIATE-транзакция
                $schedule = Schedule::whereKey($schedule->id)->lockForUpdate()->firstOrFail();

                if ($schedule->starts_at->isPast()) {
                    $this->fail('Этот сеанс уже начался.');
                }

                $existing = Booking::where('user_id', $user->id)
                    ->where('schedule_id', $schedule->id)
                    ->first();

                if ($existing?->status === Booking::CONFIRMED) {
                    $this->fail('Вы уже записаны на этот сеанс.');
                }

                $taken = $schedule->bookings()->where('status', Booking::CONFIRMED)->count();

                if ($taken >= $schedule->capacity) {
                    $this->fail('На этот сеанс не осталось свободных мест.');
                }

                // уникальный индекс (user_id, schedule_id): отменённую бронь возвращаем в строй
                if ($existing) {
                    $existing->update(['status' => Booking::CONFIRMED]);

                    return $existing;
                }

                return Booking::create([
                    'user_id' => $user->id,
                    'schedule_id' => $schedule->id,
                    'status' => Booking::CONFIRMED,
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            // страховка на случай гонки: БД не даст создать дубль
            $this->fail('Вы уже записаны на этот сеанс.');
        }
    }

    public function cancel(Booking $booking): void
    {
        $booking->update(['status' => Booking::CANCELLED]);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['schedule_id' => $message]);
    }
}
