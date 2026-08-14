<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'newsletter_email' => ['required', 'email:rfc', 'max:150'],
        ]);

        Mail::raw(
            "New Furniture Hub newsletter subscription\n\nEmail: {$data['newsletter_email']}",
            fn ($mail) => $mail->to('hello@furniturehub.com')->subject('Newsletter subscription'),
        );

        return back()->with('newsletter_status', 'Thank you for subscribing to Furniture Hub news.');
    }
}
