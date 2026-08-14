<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Mail::raw(
            "New Furniture Hub enquiry\n\nName: {$data['name']}\nEmail: {$data['email']}\nPhone: ".($data['phone'] ?? 'Not provided')."\nSubject: {$data['subject']}\n\nMessage:\n{$data['message']}",
            function ($mail) use ($data): void {
                $mail->to('hello@furniturehub.com')
                    ->replyTo($data['email'], $data['name'])
                    ->subject('Website enquiry: '.$data['subject']);
            },
        );

        return redirect()->route('contact')->with('status', 'Thank you. Your message has been sent successfully.');
    }
}
