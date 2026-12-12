<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        // honeypot: люди скрытое поле не видят, боты его заполняют
        if ($request->filled('website')) {
            return redirect()->route('contact.create')->with('status', __('Aitäh! Sõnum on saadetud.'));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $contact = ContactMessage::create($data);

        try {
            Mail::to(config('zenco.admin_email'))->send(new ContactReceived($contact));
        } catch (\Throwable $e) {
            // сообщение уже в базе, сбой почты не должен его терять
            Log::warning('Contact email failed: ' . $e->getMessage());
        }

        return redirect()->route('contact.create')->with('status', __('Aitäh! Sõnum on saadetud.'));
    }
}