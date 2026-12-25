<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

// رسائل صفحة "اتصل بنا"
class MessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.messages', compact('messages'));
    }

    public function markRead(ContactMessage $message)
    {
        $message->update(['read_at' => $message->read_at ? null : now()]);
        return back();
    }
}
