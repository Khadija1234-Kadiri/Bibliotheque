@extends('layouts.app')

@section('title', $book->title . ' – BiblioTech')

@php
    // Une seule source pour la couverture (cover_path)
    $coverSrc = $book->cover_path
        ? asset('storage/' . $book->cover_path)
        : null;
@endphp

@section('content')

    {{-- ========== Fil d'Ariane ========== --}}
    <nav class="text-sm text-muted" aria-label="Fil d'Ariane">
        <a href="{{ route('books.index') }}" class="font-medium text-navy underline hover:text-ink">Catalogue</a>
        <span class="mx-2">/</span>
        <span>{{ $book->title }}</span>
    </nav>

    {{-- ========== 1. FICHE DU LIVRE ========== --}}
    <section class="mt-6 grid grid-cols-1 gap-10 md:grid-cols-[300px_1fr]">

        {{-- Colonne gauche : couverture + actions --}}
        <aside class="space-y-5 md:sticky md:top-6 md:self-start">
            @if($coverSrc)
                <img
                    src="{{ $coverSrc }}"
                    alt="Couverture de {{ $book->title }}"
                    class="w-full h-auto rounded-xl object-cover shadow-md"
                >
            @else
                <div class="flex h-80 w-full items-center justify-center rounded-xl bg-gray-100 text-muted">
                    Couverture non disponible
                </div>
            @endif

            <div class="flex flex-col gap-3">
                @if($book->file_path)
                    <a href="#lecture" class="btn btn-primary w-full text-center">Lire en ligne</a>
                @endif

                @auth
                    @if($book->file_path)
                        <a href="{{ route('books.download', $book) }}" class="btn btn-outline w-full text-center">Télécharger</a>
                    @else
                        <span class="btn btn-outline w-full cursor-not-allowed text-center opacity-60" aria-disabled="true">
                            Fichier non disponible
                        </span>
                    @endif

                    <a href="{{ route('contact.create', ['book' => $book->id]) }}" class="btn btn-outline w-full text-center">
                        Contacter l'administration
                    </a>
                @else
                    <a href="{{ route('login', ['intended_book' => $book->id]) }}" class="btn btn-outline w-full text-center">
                        Télécharger
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline w-full text-center">
                        Contacter l'administration
                    </a>
                    <p class="text-center text-sm text-muted">
                        Connexion requise pour télécharger ou contacter l'administration.
                    </p>
                @endauth
            </div>
        </aside>

        {{-- Colonne droite : informations --}}
        <div class="space-y-6">
            <header class="space-y-3">
                @if($book->category)
                    <p class="eyebrow">{{ $book->category }}</p>
                @endif

                <h1 class="font-display text-4xl font-bold">{{ $book->title }}</h1>

                <p class="text-lg text-muted">
                    {{ $book->author }}
                    @if($book->publisher) &middot; {{ $book->publisher }} @endif
                </p>

                @if($book->is_available)
                    <span class="badge-ok badge-dot">Disponible</span>
                @else
                    <span class="badge-off badge-dot">Indisponible</span>
                @endif
            </header>

            {{-- Description --}}
            <div>
                <h2 class="mb-2 text-xl font-bold">Description</h2>
                <p class="max-w-2xl leading-relaxed">
                    {{ $book->description ?? 'Aucune description disponible pour ce livre.' }}
                </p>
            </div>

            {{-- Détails --}}
            <div>
                <h2 class="mb-3 text-xl font-bold">Détails</h2>
                <dl class="grid max-w-2xl grid-cols-1 gap-x-8 gap-y-3 rounded-xl border border-gray-200 bg-white p-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted">Auteur</dt>
                        <dd class="font-medium">{{ $book->author ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted">Éditeur</dt>
                        <dd class="font-medium">{{ $book->publisher ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted">Catégorie</dt>
                        <dd class="font-medium">{{ $book->category ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted">ISBN</dt>
                        <dd class="font-mono text-sm">{{ $book->isbn ?: '—' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- ========== 2. ZONE DE LECTURE ========== --}}
    @if($book->file_path)
        <section id="lecture" class="mt-14 scroll-mt-6">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-2xl font-bold">Lecture du livre</h2>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('books.read', $book) }}" target="_blank" rel="noopener" class="btn btn-outline">
                        Ouvrir dans un nouvel onglet
                    </a>
                    <button type="button" id="btn-fullscreen" class="btn btn-primary">
                        Plein écran
                    </button>
                </div>
            </div>

            <div id="reader" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow">
                <iframe
                    src="{{ route('books.read', $book) }}#toolbar=0&navpanes=0&scrollbar=0"
                    title="Lecture de {{ $book->title }}"
                    class="block w-full"
                    style="height: 80vh; min-height: 600px; border: none;"
                    loading="lazy"
                ></iframe>
            </div>
        </section>

        <script>
            document.getElementById('btn-fullscreen')?.addEventListener('click', function () {
                const reader = document.getElementById('reader');
                if (reader.requestFullscreen) reader.requestFullscreen();
            });
        </script>
    @endif

@endsection