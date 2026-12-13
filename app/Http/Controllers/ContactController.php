<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        // Honeypot: bot biasanya mengisi field tersembunyi ini.
        if (filled($request->input('website'))) {
            return to_route('contact')->with('status', 'Terima kasih! Pesan Anda telah terkirim.');
        }

        Message::query()->create($request->safe()->only(['name', 'email', 'phone', 'subject', 'message']));

        return to_route('contact')->with('status', 'Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
    }
}
