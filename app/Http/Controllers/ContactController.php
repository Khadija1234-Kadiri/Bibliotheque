<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Message::create([
            'sender_id'   => $request->user()->id,
            'receiver_id' => User::where('role', 'admin')->value('id'),
            'subject'     => $validated['subject'],
            'body'        => $validated['message'],
            'is_read'     => false,
        ]);

        return back()->with('success', "Votre message a bien été envoyé à l'administration.");
    }
}
