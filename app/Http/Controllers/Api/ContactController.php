<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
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
            Log::warning('Contact email failed: ' . $e->getMessage());
        }

        return response()->json(['message' => __('Aitäh! Sõnum on saadetud.')], 201);
    }
}