<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()
            ->with('schedule.yogaClass.instructor')
            ->latest('id')
            ->get();

        return view('account', compact('bookings'));
    }
}
