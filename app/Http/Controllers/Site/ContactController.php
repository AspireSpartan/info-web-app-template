<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('site.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $message = ContactMessage::create($request->answers());

        if ($address = config('site.notify_email')) {
            try {
                Mail::to($address)->send(new ContactMessageReceived($message));
            } catch (Throwable $error) {
                // The message is already saved in the admin area, so a mail
                // problem is the site owner's to fix, not the visitor's.
                report($error);
            }
        }

        return to_route('contact')->with('success', 'Thank you! Your message has been sent. We will get back to you soon.');
    }
}
