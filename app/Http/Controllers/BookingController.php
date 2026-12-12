<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\YogaClass;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Request $request): View
    {
        $request->validate(['class' => ['nullable', 'integer']]);

        $classes = YogaClass::with('instructor')->orderBy('title')->get();
        $selected = $classes->firstWhere('id', (int) $request->query('class'));

        $schedules = collect();
        $bookedIds = [];

        if ($selected) {
            $schedules = $selected->schedules()
                ->where('starts_at', '>', now())
                ->orderBy('starts_at')
                ->withCount(['bookings as taken_count' => fn ($q) => $q->where('status', Booking::CONFIRMED)])
                ->get();

            $bookedIds = $request->user()->bookings()
                ->where('status', Booking::CONFIRMED)
                ->pluck('schedule_id')
                ->all();
        }

        return view('booking.create', compact('classes', 'selected', 'schedules', 'bookedIds'));
    }

    public function store(Request $request, BookingService $service): RedirectResponse
    {
        $data = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
        ]);

        $schedule = Schedule::findOrFail($data['schedule_id']);
        $booking = $service->book($request->user(), $schedule);

        try {
            Mail::to($request->user())->send(new BookingConfirmed($booking));
        } catch (\Throwable $e) {
            // сбой почты не должен отменять уже созданную бронь
            Log::warning('Booking confirmation email failed: ' . $e->getMessage());
        }

        return redirect()->route('account')->with('status', 'Вы записаны! Подтверждение отправлено на email.');
    }

    public function cancel(Booking $booking, BookingService $service): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        $service->cancel($booking);

        return back()->with('status', 'Бронирование отменено.');
    }
}