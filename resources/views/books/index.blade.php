@extends('layouts.app')

@section('title', 'Catalogue – Biblio Tech')

@section('content')
    <div class="mb-10">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Le savoir, bien classé.</h1>
        <p class="mt-2 text-sm text-slate-600">
            Parcourez le catalogue sans compte. Le téléchargement et le contact demandent un compte gratuit.
        </p>

        <form method="GET" action="{{ route('books.index') }}" class="mt-6 flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Titre, auteur ou ISBN..."
                class="flex-1 rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-700 focus:outline-none"
            >

            

            <button
                type="submit"
                class="rounded-lg bg-[#253746] px-6 py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition"
            >
                Rechercher
            </button>
        </form>
    </div>

    <section>
        <h2 class="text-xl font-semibold text-slate-900 mb-6">Catalogue des ouvrages</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($books as $book)
                <article class="rounded-xl border border-stone-200/90 bg-white overflow-hidden flex flex-col justify-between shadow-xs">
                    <div>
                        <div class="h-44 bg-[#253746] flex items-end p-4">
                            @if($book->cover_url)
                                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-white font-semibold text-base leading-snug">{{ $book->title }}</span>
                            @endif
                        </div>

                        <div class="p-4">
                            <h3 class="font-semibold text-slate-900 text-base">{{ $book->title }}</h3>
                            <p class="text-sm text-slate-500 mt-0.5">{{ $book->author }}</p>

                            <div class="mt-3">
                                @if($book->is_available)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                        Disponible
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-medium text-stone-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-stone-400"></span>
                                        Indisponible
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="px-4 pb-4">
                        <a
                            href="{{ route('books.show', $book) }}"
                            class="block w-full text-center rounded-lg border border-stone-300 bg-white py-2 text-sm font-medium text-slate-800 hover:bg-stone-50 transition"
                        >
                            Voir le détail
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-sm text-slate-500">Aucun ouvrage trouvé.</p>
            @endforelse
        </div>
    </section>
@endsection