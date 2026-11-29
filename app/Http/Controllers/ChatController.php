<?php

namespace App\Http\Controllers;


use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Afficher la conversation entre le membre et l'administration.
     */
    public function index()
    {
        $userId = auth()->id();

        $messages = Message::whereNull('subject')
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                      ->orWhere('receiver_id', $userId);
            })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        // Marquer les réponses de l'administration comme lues.
        Message::whereNull('subject')
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.index', compact('messages'));
    }

    /**
     * Envoyer un message à l'administration.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $adminId = User::where('role', 'admin')->value('id');

        if (!$adminId) {
            return back()->with('error', 'Aucun administrateur disponible.');
        }

        Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $adminId,
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        return back()->with('success', 'Message envoyé avec succès.');
    }
}
