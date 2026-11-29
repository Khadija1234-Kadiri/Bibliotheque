@extends('layouts.app')

@section('title', ($book->exists ? 'Modifier un livre' : 'Ajouter un livre') . ' – Biblio Tech')

@section('content')
    @php
        $input = 'w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-700 focus:outline-none';
        $label = 'block text-sm font-medium text-slate-800 mb-1.5';
    @endphp

    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">{{ $book->exists ? 'Modifier un livre' : 'Ajouter un livre' }}</h1>

        <form method="POST"
              action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}"
              enctype="multipart/form-data"
              class="rounded-xl border border-stone-200 bg-white p-6 space-y-5">
            @csrf
            @if($book->exists) @method('PUT') @endif

            <div>
                <label for="title" class="{{ $label }}">Titre</label>
                <input id="title" name="title" type="text" required value="{{ old('title', $book->title) }}" class="{{ $input }}">
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="author" class="{{ $label }}">Auteur</label>
                    <input id="author" name="author" type="text" required value="{{ old('author', $book->author) }}" class="{{ $input }}">
                    @error('author') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="publisher" class="{{ $label }}">Éditeur</label>
                    <input id="publisher" name="publisher" type="text" value="{{ old('publisher', $book->publisher) }}" class="{{ $input }}">
                    @error('publisher') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="isbn" class="{{ $label }}">ISBN</label>
                    <input id="isbn" name="isbn" type="text" value="{{ old('isbn', $book->isbn) }}" class="{{ $input }}">
                    @error('isbn') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category" class="{{ $label }}">Catégorie</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $book->category) }}" class="{{ $input }}">
                    @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="{{ $label }}">Description</label>
                <textarea id="description" name="description" rows="5" class="{{ $input }}">{{ old('description', $book->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="cover" class="{{ $label }}">Couverture <span class="font-normal text-slate-500">(image, 2 Mo max)</span></label>
                    <input id="cover" name="cover" type="file" accept="image/*" class="block w-full text-sm text-slate-700">
                    @error('cover') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="file" class="{{ $label }}">Fichier à télécharger <span class="font-normal text-slate-500">(PDF ou EPUB, 20 Mo max)</span></label>
                    <input id="file" name="file" type="file" accept=".pdf,.epub" class="block w-full text-sm text-slate-700">
                    @if($book->file_path) <p class="mt-1 text-xs text-slate-500">Un fichier est déjà enregistré ; en choisir un autre le remplace.</p> @endif
                    @error('file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-800">
                <input type="hidden" name="is_available" value="0">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $book->is_available)) class="h-4 w-4 rounded border-stone-300">
                Livre disponible
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-[#253746] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition">
                    {{ $book->exists ? 'Enregistrer' : 'Ajouter le livre' }}
                </button>
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Annuler</a>
            </div>
        </form>
    </div>
@endsection
