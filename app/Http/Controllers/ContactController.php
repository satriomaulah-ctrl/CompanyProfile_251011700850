<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:3000'],
            // Honeypot anti-spam: hidden field, bots usually fill it in.
            'company_url' => ['prohibited'],
        ]);

        Message::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'subject' => 'Website inquiry',
            'body'    => $data['message'] ?? '',
        ]);

        return redirect()
            ->to(route('contact') . '#form')
            ->with('success', "Your message has been sent! We'll get back to you shortly.");
    }
}
