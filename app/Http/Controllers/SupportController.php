<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        Mail::raw("From: {$validated['name']} <{$validated['email']}>\n\n{$validated['message']}", function ($mail) use ($validated) {
            $mail->to('support@yourdomain.com')
                ->subject($validated['subject']);
        });

        return back()->with('success', 'Your message has been sent successfully.');
    }

    public function supportPage()
    {
        return view('business.pages.support-page');
    }
}
