<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\YogaClassRequest;
use App\Models\Booking;
use App\Models\Instructor;
use App\Models\YogaClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(): View
    {
        $classes = YogaClass::with('instructor')->withCount('schedules')->latest('id')->paginate(10);

        return view('admin.classes.index', compact('classes'));
    }

    public function create(): View
    {
        return view('admin.classes.create', [
            'yogaClass' => new YogaClass(['level' => 'beginner', 'duration' => 60]),
            'instructors' => Instructor::orderBy('name')->get(),
        ]);
    }

    public function store(YogaClassRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            // имя файла генерирует Laravel, оригинальное имя пользователя не используется
            $data['image'] = $request->file('image')->store('classes', 'public');
        }

        YogaClass::create($data);

        return redirect()->route('admin.classes.index')->with('status', 'Занятие создано.');
    }

    public function edit(YogaClass $yogaClass): View
    {
        $yogaClass->load(['schedules' => fn ($q) => $q
            ->orderBy('starts_at')
            ->withCount(['bookings as taken_count' => fn ($b) => $b->where('status', Booking::CONFIRMED)])]);

        return view('admin.classes.edit', [
            'yogaClass' => $yogaClass,
            'instructors' => Instructor::orderBy('name')->get(),
        ]);
    }

    public function update(YogaClassRequest $request, YogaClass $yogaClass): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($yogaClass->image) {
                Storage::disk('public')->delete($yogaClass->image);
            }
            $data['image'] = $request->file('image')->store('classes', 'public');
        }

        $yogaClass->update($data);

        return redirect()->route('admin.classes.edit', $yogaClass)->with('status', 'Занятие обновлено.');
    }

    public function destroy(YogaClass $yogaClass): RedirectResponse
    {
        if ($yogaClass->image) {
            Storage::disk('public')->delete($yogaClass->image);
        }

        $yogaClass->delete(); // расписание и брони удаляются каскадом

        return redirect()->route('admin.classes.index')->with('status', 'Занятие удалено.');
    }
}
