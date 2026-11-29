@extends('layouts.app')

@section('title', $book->title . ' – Biblio Tech')

@section('content')
    <div class="mb-6">
        <a href="{{ route('books.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
            &larr; Retour au catalogue
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
        <div class="md:col-span-4">
            <div class="aspect-[3/4] rounded-2xl bg-[#253746] p-6 flex items-end shadow-sm">
                @if($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover rounded-xl">
                @else
                    <span class="text-2xl font-bold text-white">{{ $book->title }}</span>
                @endif
            </div>
        </div>

        <div class="md:col-span-8 space-y-5">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">{{ $book->title }}</h1>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $book->author }} @if($book->publisher) &middot; {{ $book->publisher }} @endif
                </p>
                <p class="mt-1 text-xs text-slate-500">ISBN {{ $book->isbn }}</p>
            </div>

            <div>
                @if($book->is_available)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                        Disponible
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-3 py-1 text-xs font-medium text-stone-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-stone-400"></span>
                        Indisponible
                    </span>
                @endif
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-5 text-sm leading-relaxed text-slate-700">
                {{ $book->description ?? '[Description du livre]' }}
            </div>

            @auth
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ route('books.download', $book) }}"
                        class="rounded-lg bg-[#253746] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition"
                    >
                        Télécharger
                    </a>
                    <a
                        href="{{ route('contact.create', ['book' => $book->id]) }}"
                        class="rounded-lg border border-stone-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 hover:bg-stone-50 transition"
                    >
                        Contacter l'administration
                    </a>
                </div>
            @else
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ route('login', ['intended_book' => $book->id]) }}"
                        class="rounded-lg bg-[#253746] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition"
                    >
                        Télécharger
                    </a>
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg border border-stone-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 hover:bg-stone-50 transition"
                    >
                        Contacter l'administration
                    </a>
                </div>
                <p class="text-xs text-slate-500">
                    Connexion requise pour télécharger ou contacter l'administration.
                </p>
            @endauth
        </div>
    </div>
@endsection