<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Schedule;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        // только собственные брони пользователя
        return BookingResource::collection(
            $request->user()->bookings()->with('schedule.yogaClass')->latest('id')->paginate(15)
        );
    }

    public function store(Request $request, BookingService $service): JsonResponse
    {
        $data = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
        ]);

        // проверки мест и дублей делает общий сервис, как и на сайте
        $booking = $service->book($request->user(), Schedule::findOrFail($data['schedule_id']));

        try {
            Mail::to($request->user())->send(new BookingConfirmed($booking));
        } catch (\Throwable $e) {
            Log::warning('Booking confirmation email failed: ' . $e->getMessage());
        }

        return (new BookingResource($booking->load('schedule.yogaClass')))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Booking $booking, BookingService $service): BookingResource
    {
        Gate::authorize('cancel', $booking);

        $service->cancel($booking);

        return new BookingResource($booking->load('schedule.yogaClass'));
    }
}