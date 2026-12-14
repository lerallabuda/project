<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $users = User::withCount('bookings')
            ->when($data['q'] ?? null, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")
            ))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['general' => __('Oma rolli ega kontot ei saa muuta ega kustutada.')]);
        }

        $data = $request->validate(['role' => ['required', Rule::in(['user', 'admin'])]]);

        // роль не в $fillable, поэтому присваиваем явно
        $user->role = $data['role'];
        $user->save();

        return back()->with('status', __('Roll on uuendatud.'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['general' => __('Oma rolli ega kontot ei saa muuta ega kustutada.')]);
        }

        $user->delete(); // брони удаляются каскадом

        return back()->with('status', __('Kasutaja on kustutatud.'));
    }
}
