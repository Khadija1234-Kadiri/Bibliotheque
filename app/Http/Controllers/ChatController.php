<?php
 
namespace App\Http\Controllers;
 
use App\Models\Book;
use App\Models\Message;
use Illuminate\Http\Request;
 
class ChatController extends Controller
{
    public function ask(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
        ]);
 
        $texte = $validated['message'];
        $userMessage = mb_strtolower($texte);
        $user = $request->user();
 
        // Sauvegarder le message de l'utilisateur
        Message::create([
            'user_id' => $user->id,
            'type'    => 'user',
            'content' => $texte,
        ]);
 
        // --- Logique par mots-clés ---
        if (str_contains($userMessage, 'disponible') || str_contains($userMessage, 'livre')) {
            $count = Book::where('disponible', true)->count();
            $reply = "Nous avons actuellement <strong>{$count} livres</strong> disponibles à la bibliothèque. Vous pouvez les rechercher directement via la barre de recherche centrale !";
        }
        elseif (str_contains($userMessage, 'bonjour') || str_contains($userMessage, 'salut')) {
            // e() échappe le prénom : la réponse est affichée en HTML par le JavaScript
            $reply = "Bonjour " . e($user->first_name) . " ! Comment puis-je vous aider dans vos recherches aujourd'hui ?";
        }
        elseif (str_contains($userMessage, 'contact') || str_contains($userMessage, 'aide')) {
            $reply = "Si vous rencontrez un problème, vous pouvez laisser un message à l'administrateur en utilisant le formulaire de <strong>Contact</strong> en bas de page.";
        }
        else {
            $reply = "Je suis le chat de la bibliothèque. Essayez de me demander si un 'livre' est 'disponible' ou d'utiliser le formulaire de contact si vous avez besoin d'un administrateur !";
        }
 
        // Sauvegarder la réponse du bot
        Message::create([
            'user_id' => $user->id,
            'type'    => 'bot',
            'content' => $reply,
        ]);
 
        // Réponse JSON pour le JavaScript
        return response()->json(['reply' => $reply]);
    }
}