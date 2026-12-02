<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /** Les fichiers téléchargeables sont privés : ils ne sortent que par download(). */
    private const FILE_DISK = 'local';
    private const FILE_DIR  = 'books/files';

    /* ===================== PUBLIC ===================== */

   public function index(Request $request)
{
    // Recherche des ouvrages
    $query = Book::search($request->query('q'));

    // Filtrage par catégorie
    if ($request->filled('category')) {
        $query->where('category', $request->query('category'));
    }

    // Pagination
    $books = $query->latest()->paginate(9)->withQueryString();

    // Nombre total d'ouvrages
    $totalBooks = Book::count();

    // Nombre d'ouvrages par catégorie
    $categories = Book::query()
        ->whereNotNull('category')
        ->where('category', '!=', '')
        ->selectRaw('category, COUNT(*) as count')
        ->groupBy('category')
        ->orderBy('category')
        ->pluck('count', 'category');

    return view('books.index', compact(
        'books',
        'categories',
        'totalBooks'
    ));
}

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }
    
     public function read(Book $book)
{
    abort_unless($book->is_available, 404);

    $disk = Storage::disk('local');

    abort_unless(
        $book->file_path && $disk->exists($book->file_path),
        404,
        'Fichier du livre introuvable.'
    );

    $path = $disk->path($book->file_path);

    abort_unless(
        strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf',
        415,
        'Ce format ne peut pas être affiché dans le lecteur PDF.'
    );

    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="livre.pdf"',
    ]);
}


    /* ===================== COMPTE REQUIS ===================== */

    public function download(Book $book)
{
    abort_unless(
        $book->is_available,
        403,
        'Ce livre n’est pas disponible.'
    );

    abort_unless(
        $book->file_path &&
        Storage::disk(self::FILE_DISK)->exists($book->file_path),
        404,
        'Aucun fichier disponible pour ce livre.'
    );

    $extension = pathinfo($book->file_path, PATHINFO_EXTENSION);

    return Storage::disk(self::FILE_DISK)->download(
        $book->file_path,
        Str::slug($book->title) . '.' . $extension
    );
}

    /* ===================== ADMIN ===================== */

    public function create()
    {
        return view('admin.books.form', ['book' => new Book(['is_available' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('books/covers', 'public');
        }
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store(self::FILE_DIR, self::FILE_DISK);
        }

        Book::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Livre ajouté avec succès.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);

        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('books/covers', 'public');
        }
        if ($request->hasFile('file')) {
            if ($book->file_path) {
                Storage::disk(self::FILE_DISK)->delete($book->file_path);
            }
            $data['file_path'] = $request->file('file')->store(self::FILE_DIR, self::FILE_DISK);
        }

        $book->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Livre mis à jour.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }
        if ($book->file_path) {
            Storage::disk(self::FILE_DISK)->delete($book->file_path);
        }

        $book->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Livre supprimé.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'publisher'   => ['nullable', 'string', 'max:255'],
            'isbn'        => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'category'    => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'cover'       => ['nullable', 'image', 'max:2048'],
            'file'        => ['nullable', 'file', 'mimes:pdf,epub', 'max:20480'],
        ]);

        $data['is_available'] = $request->boolean('is_available');
        unset($data['cover'], $data['file']);

        return $data;
    }
}
