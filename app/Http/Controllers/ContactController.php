<?php
 
namespace App\Http\Controllers;
 
use App\Models\Message;
use Illuminate\Http\Request;
 
class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);
 
        Message::create([
            'user_id'      => $request->user()?->id, // null si le visiteur n'est pas connecté
            'type'         => 'contact',
            'sender_name'  => $data['name'],
            'sender_email' => $data['email'],
            'content'      => $data['message'],
        ]);
 
        $status = "Votre message a bien été envoyé à l'administrateur.";
 
        // Compatible avec un envoi JavaScript (fetch) comme avec un formulaire classique
        if ($request->expectsJson()) {
            return response()->json(['status' => $status]);
        }
 
        return back()->with('success', $status);
    }
}
 