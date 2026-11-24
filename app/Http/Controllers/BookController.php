<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /* Côté visiteur / API : afficher la liste et gérer la recherche */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $books = Book::where('disponible', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('titre', 'like', "%{$search}%")
                      ->orWhere('auteur', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        // Réponse API pour Thunder Client
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $books
            ], 200);
        }

        // Vue Web
        return view('visiteur.accueil', compact('books', 'search'));
    }

    /* Afficher un seul livre (Détail) */
    public function show(Request $request, Book $book)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $book
            ], 200);
        }

        return view('visiteur.show', compact('book'));
    }

    /* Côté admin : formulaire d'ajout */
    public function create()
    {
        return view('admin.books.ajouter');
    }

    /* Côté admin / API : enregistrer un nouveau livre */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'categorie' => 'nullable|string|max:255',
            'disponible' => 'boolean',
        ]);

        $data['disponible'] = $request->boolean('disponible', true);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('livres', 'public');
        }

        $book = Book::create($data);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Livre créé avec succès !',
                'data' => $book
            ], 201);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Livre ajouté avec succès !');
    }

    /* Côté admin / API : modifier un livre */
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'categorie' => 'nullable|string|max:255',
            'disponible' => 'boolean',
        ]);

        if ($request->has('disponible')) {
            $data['disponible'] = $request->boolean('disponible');
        }

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $data['image'] = $request->file('image')->store('livres', 'public');
        }

        $book->update($data);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Livre mis à jour avec succès !',
                'data' => $book
            ], 200);
        }

        return back()->with('success', 'Livre mis à jour.');
    }

    /* Côté admin / API : supprimer un livre */
    public function destroy(Request $request, Book $book)
    {
        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Livre supprimé avec succès !'
            ], 200);
        }

        return back()->with('success', 'Livre supprimé.');
    }
}