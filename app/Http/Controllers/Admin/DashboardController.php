<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Boîte de réception : messages envoyés par les membres (pas les réponses des administrateurs). */
    private function inbox()
    {
       return Message::whereHas('sender', function ($query) {$query->where('role', 'member');});
    }

    public function index()
    {
        $membersCount = User::where('role', 'member')->count();
        $booksCount          = Book::count();
        $unreadMessagesCount = $this->inbox()->where('is_read', false)->count();
        $books               = Book::latest()->get();

        return view('admin.dashboard', compact('membersCount', 'booksCount', 'unreadMessagesCount', 'books'));
    }

    public function users()
    {
        $users = User::orderByRaw("role = 'admin' desc")->latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function destroyUser(User $user)
    {
        abort_if($user->isAdmin(), 403, 'Un administrateur ne peut pas être supprimé ici.');

        $user->delete();

        return back()->with('success', 'Compte supprimé.');
    }

    public function messages()
    {
        $messages = $this->inbox()->with('sender')->latest()->take(100)->get();

        return view('admin.messages.index', compact('messages'));
    }

    public function markRead(Message $message)
    {
        abort_if($message->sender?->isAdmin() ?? true, 404);

    $message->update(['is_read' => true]);

    return back();
    }

    /** Réponse de l'administrateur : elle apparaît dans le chat du membre. */
    public function reply(Request $request, Message $message)
    {
        abort_if($message->sender?->isAdmin() ?? true, 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'sender_id'   => $request->user()->id,
            'receiver_id' => $message->sender_id,
            'body'        => $validated['body'],
            'is_read'     => false,
        ]);

        $message->update(['is_read' => true]);

        return back()->with('success', 'Réponse envoyée.');
    }
}
