<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;

class ContactInboxController extends Controller
{
    public function index()
    {
        return view('site.inbox', ['messages' => ContactMessage::latest()->paginate(15)]);
    }

    public function read(ContactMessage $message)
    {
        $message->forceFill(['read_at' => $message->read_at ?? now()])->save();

        return back()->with('success', 'Le message a été marqué comme lu.');
    }
}
