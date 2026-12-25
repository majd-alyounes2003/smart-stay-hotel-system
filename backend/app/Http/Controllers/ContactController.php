<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        if (filled($request->input('website'))) {   // honeypot
            return redirect()->route('contact');
        }

        $data = $request->validate(ContactMessage::rules());

        ContactMessage::create($data + ['locale' => app()->getLocale()]);

        return redirect()->route('contact')->with('success', ['msg.contact_sent']);
    }
}
