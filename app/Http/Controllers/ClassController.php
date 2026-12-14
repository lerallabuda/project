<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Instructor;
use App\Models\YogaClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', Rule::in(YogaClass::LEVELS)],
            'instructor' => ['nullable', 'integer'],
            'sort' => ['nullable', Rule::in(['newest', 'price_asc', 'price_desc', 'duration'])],
        ]);

        $query = YogaClass::query()
            ->with('instructor')
            ->when($data['q'] ?? null, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('title', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%")
            ))
            ->when($data['level'] ?? null, fn ($q, $v) => $q->where('level', $v))
            ->when($data['instructor'] ?? null, fn ($q, $v) => $q->where('instructor_id', $v));

        match ($data['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'duration' => $query->orderBy('duration'),
            default => $query->latest('id'),
        };

        return view('classes.index', [
            'classes' => $query->paginate(9)->withQueryString(),
            'instructors' => Instructor::orderBy('name')->get(),
        ]);
    }

    public function show(YogaClass $yogaClass): View
    {
        $yogaClass->load('instructor');

        $schedules = $yogaClass->schedules()
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->withCount(['bookings as taken_count' => fn ($q) => $q->where('status', Booking::CONFIRMED)])
            ->get();

        return view('classes.show', compact('yogaClass', 'schedules'));
    }
}
