<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Schedule;
use App\Models\User;
use App\Models\YogaClass;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::count(),
            'classes' => YogaClass::count(),
            'upcoming' => Schedule::where('starts_at', '>', now())->count(),
            'bookings' => Booking::where('status', Booking::CONFIRMED)
                ->whereHas('schedule', fn ($q) => $q->where('starts_at', '>', now()))
                ->count(),
            'messages' => ContactMessage::where('status', 'new')->count(),
        ];

        $latestBookings = Booking::with(['user', 'schedule.yogaClass'])->latest('id')->limit(5)->get();
        $latestMessages = ContactMessage::latest('id')->limit(5)->get();

        $popular = YogaClass::query()
            ->select('classes.*')
            ->selectSub(
                Booking::query()
                    ->selectRaw('count(*)')
                    ->join('schedules', 'schedules.id', '=', 'bookings.schedule_id')
                    ->whereColumn('schedules.class_id', 'classes.id')
                    ->where('bookings.status', Booking::CONFIRMED),
                'bookings_total'
            )
            ->orderByDesc('bookings_total')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestBookings', 'latestMessages', 'popular'));
    }
}
