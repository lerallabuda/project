<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InstructorRequest;
use App\Models\Instructor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(): View
    {
        $instructors = Instructor::withCount('classes')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.instructors.index', compact('instructors'));
    }

    public function create(): View
    {
        return view('admin.instructors.create', [
            'instructor' => new Instructor,
            'photos' => config('instructor_photos', []),
        ]);
    }

    public function store(InstructorRequest $request): RedirectResponse
    {
        Instructor::create($request->validated());

        return redirect()
            ->route('admin.instructors.index')
            ->with('status', __('Juhendaja on loodud.'));
    }

    public function edit(Instructor $instructor): View
    {
        return view('admin.instructors.edit', [
            'instructor' => $instructor,
            'photos' => config('instructor_photos', []),
        ]);
    }

    public function update(
        InstructorRequest $request,
        Instructor $instructor
    ): RedirectResponse {
        $instructor->update($request->validated());

        return redirect()
            ->route('admin.instructors.index')
            ->with('status', __('Juhendaja on uuendatud.'));
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        if ($instructor->classes()->exists()) {
            return back()->withErrors([
                'general' => __(
                    'Juhendajal on tunde, mida ei saa kustutada. Kustuta või määra tunnid esmalt ümber.'
                ),
            ]);
        }

        // Фотография находится в общей галерее,
        // поэтому при удалении инструктора файл не удаляем.

        $instructor->delete();

        return redirect()
            ->route('admin.instructors.index')
            ->with('status', __('Juhendaja on kustutatud.'));
    }
}
