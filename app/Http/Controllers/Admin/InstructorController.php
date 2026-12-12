<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InstructorRequest;
use App\Models\Instructor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(): View
    {
        $instructors = Instructor::withCount('classes')->orderBy('name')->paginate(10);

        return view('admin.instructors.index', compact('instructors'));
    }

    public function create(): View
    {
        return view('admin.instructors.create', ['instructor' => new Instructor()]);
    }

    public function store(InstructorRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('instructors', 'public');
        }

        Instructor::create($data);

        return redirect()->route('admin.instructors.index')->with('status', __('Juhendaja on loodud.'));
    }

    public function edit(Instructor $instructor): View
    {
        return view('admin.instructors.edit', compact('instructor'));
    }

    public function update(InstructorRequest $request, Instructor $instructor): RedirectResponse
    {
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            if ($instructor->photo) {
                Storage::disk('public')->delete($instructor->photo);
            }
            $data['photo'] = $request->file('photo')->store('instructors', 'public');
        }

        $instructor->update($data);

        return redirect()->route('admin.instructors.index')->with('status', __('Juhendaja on uuendatud.'));
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        if ($instructor->classes()->exists()) {
            return back()->withErrors([
                'general' => __('Juhendajal on tunde, mida ei saa kustutada. Kustuta või määra tunnid esmalt ümber.'),
            ]);
        }

        if ($instructor->photo) {
            Storage::disk('public')->delete($instructor->photo);
        }

        $instructor->delete();

        return redirect()->route('admin.instructors.index')->with('status', __('Juhendaja on kustutatud.'));
    }
}