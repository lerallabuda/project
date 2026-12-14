<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in([Booking::CONFIRMED, Booking::CANCELLED])],
        ]);

        $bookings = Booking::with(['user', 'schedule.yogaClass'])
            ->when($data['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function cancel(Booking $booking, BookingService $service): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        $service->cancel($booking);

        return back()->with('status', 'Бронирование отменено.');
    }
}
