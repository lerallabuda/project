<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\YogaClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function store(Request $request, YogaClass $yogaClass): RedirectResponse
    {
        $data = $request->validate([
            'starts_at' => ['required', 'date', 'after:now'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $yogaClass->schedules()->create($data);

        return back()->with('status', 'Сеанс добавлен.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        if ($schedule->bookings()->where('status', Booking::CONFIRMED)->exists()) {
            return back()->withErrors(['schedule' => 'Нельзя удалить сеанс с активными бронированиями. Сначала отмените их.']);
        }

        $schedule->delete();

        return back()->with('status', 'Сеанс удалён.');
    }
}
