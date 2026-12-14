<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if ($booking->status === Booking::CANCELLED) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        // пользователь отменяет только свои брони и только до начала занятия
        return $booking->user_id === $user->id && $booking->schedule->starts_at->isFuture();
    }
}
