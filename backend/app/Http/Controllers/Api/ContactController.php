<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(ContactMessage::rules());
        ContactMessage::create($data + ['locale' => app()->getLocale()]);

        return response()->json(['message' => __('msg.contact_sent')], 201);
    }
}
