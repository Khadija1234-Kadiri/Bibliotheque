@extends('layouts.app')

@section('title', 'Catalogue – BiblioTech')

@section('content')
    @php
        $tints          = ['bg-navy', 'bg-ink', 'bg-[#3E5568]', 'bg-terra'];
        $categories     = $categories ?? [];
        $activeCategory = request('category');
        $searchQuery    = trim((string) request('q'));
        $hasFilters     = $searchQuery !== '' || filled($activeCategory);

        // Compatible avec ->get() ET ->paginate()
        $isPaginated = $books instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $resultCount = $isPaginated ? $books->total() : $books->count();
        $totalBooks  = $totalBooks ?? $resultCount;

        $fmt = fn ($n) => number_format($n, 0, ',', ' ');
    @endphp

    {{-- ================= EN-TÊTE ================= --}}
    <header class="mb-8">
        <nav class="mb-5 text-xs text-muted" aria-label="Fil d'Ariane">
            <ol class="flex items-center gap-1">
                <li><a href="{{ url('/') }}" class="hover:underline">Accueil</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page">Catalogue</li>
            </ol>
        </nav>

        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="max-w-xl">
                <p class="eyebrow mb-2">Bibliothèque numérique</p>
                <h1 class="font-display text-3xl font-bold sm:text-4xl">Explorez notre catalogue</h1>
                <p class="mt-2 text-sm text-muted">
                    Recherchez vos lectures et consultez leurs fiches détaillées.
                </p>
            </div>

            <div class="rounded-xl bg-white px-5 py-3 shadow-sm">
                <p class="text-xs text-muted">Ouvrages au catalogue</p>
                <p class="text-2xl font-bold tabular-nums text-navy">{{ $fmt($totalBooks) }}</p>
            </div>
        </div>
    </header>

    {{-- ================= RECHERCHE ================= --}}
    <form method="GET" action="{{ route('books.index') }}" role="search"
          class="mb-4 rounded-xl bg-white p-4 shadow-sm sm:p-5">

        @if($activeCategory)
            <input type="hidden" name="category" value="{{ $activeCategory }}">
        @endif

        <label for="q" class="mb-2 block text-sm font-semibold">Que souhaitez-vous lire ?</label>

        <div class="flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>
                </svg>
                <input id="q" type="search" name="q" value="{{ $searchQuery }}"
                       placeholder="Titre, auteur, mot-clé ou ISBN…"
                       autocomplete="off" enterkeyhint="search"
                       class="field w-full pl-10 pr-12">
                <kbd class="pointer-events-none absolute right-3 top-1/2 hidden -translate-y-1/2 rounded border border-gray-200 px-1.5 py-0.5 font-mono text-[10px] text-muted sm:block"
                     aria-hidden="true">/</kbd>
            </div>

            <button type="submit" class="btn btn-primary">Rechercher</button>
        </div>
    </form>

    {{-- Filtres actifs (supprimables en un clic) --}}
    @if($hasFilters)
        <div class="mb-6 flex flex-wrap items-center gap-2 text-sm">
            <span class="text-xs text-muted">Filtres actifs :</span>

            @if($searchQuery !== '')
                <a href="{{ route('books.index', request()->except('q', 'page')) }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-medium shadow-sm ring-1 ring-gray-200 hover:ring-terra"
                   aria-label="Retirer la recherche {{ $searchQuery }}">
                    « {{ \Illuminate\Support\Str::limit($searchQuery, 30) }} »
                    <span aria-hidden="true">&times;</span>
                </a>
            @endif

            @if($activeCategory)
                <a href="{{ route('books.index', request()->except('category', 'page')) }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-medium shadow-sm ring-1 ring-gray-200 hover:ring-terra"
                   aria-label="Retirer la catégorie {{ $activeCategory }}">
                    {{ $activeCategory }}
                    <span aria-hidden="true">&times;</span>
                </a>
            @endif

            <a href="{{ route('books.index') }}" class="ml-1 text-xs text-muted underline hover:text-ink">
                Tout réinitialiser
            </a>
        </div>
    @else
        <div class="mb-6"></div>
    @endif

    {{-- ================= CATÉGORIES (mobile : pastilles défilantes) ================= --}}
    @if(count($categories))
        <nav class="-mx-1 mb-6 flex gap-2 overflow-x-auto px-1 pb-1 lg:hidden" aria-label="Catégories">
            <a href="{{ route('books.index', request()->except('category', 'page')) }}"
               @if(!$activeCategory) aria-current="true" @endif
               class="whitespace-nowrap rounded-full px-4 py-1.5 text-sm ring-1
                      {{ !$activeCategory ? 'bg-navy text-white ring-navy' : 'bg-white text-ink ring-gray-200' }}">
                Toutes
            </a>
            @foreach($categories as $name => $count)
                <a href="{{ route('books.index', array_merge(request()->except('page'), ['category' => $name])) }}"
                   @if($activeCategory === $name) aria-current="true" @endif
                   class="whitespace-nowrap rounded-full px-4 py-1.5 text-sm ring-1
                          {{ $activeCategory === $name ? 'bg-navy text-white ring-navy' : 'bg-white text-ink ring-gray-200' }}">
                    {{ $name }}
                </a>
            @endforeach
        </nav>
    @endif

    {{-- ================= CONTENU ================= --}}
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-[240px_1fr]">

        {{-- ---------- Colonne gauche (desktop) ---------- --}}
        <aside class="hidden space-y-5 lg:sticky lg:top-6 lg:block lg:self-start">

            <nav class="rounded-xl bg-white p-5 shadow-sm" aria-label="Catégories">
                <h2 class="font-bold">Catégories</h2>
                <p class="mb-4 mt-1 text-xs text-muted">Parcourez les ouvrages par thème.</p>

                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('books.index', request()->except('category', 'page')) }}"
                           @if(!$activeCategory) aria-current="true" @endif
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm transition
                                  {{ !$activeCategory ? 'bg-gray-100 font-semibold text-navy' : 'hover:bg-gray-50' }}">
                            <span>Toutes les catégories</span>
                            <span class="text-xs tabular-nums text-muted">{{ $fmt($totalBooks) }}</span>
                        </a>
                    </li>

                    @foreach($categories as $name => $count)
                        <li>
                            <a href="{{ route('books.index', array_merge(request()->except('page'), ['category' => $name])) }}"
                               @if($activeCategory === $name) aria-current="true" @endif
                               class="flex items-center justify-between rounded-lg px-3 py-2 text-sm transition
                                      {{ $activeCategory === $name ? 'bg-gray-100 font-semibold text-navy' : 'hover:bg-gray-50' }}">
                                <span class="truncate">{{ $name }}</span>
                                <span class="ml-2 text-xs tabular-nums text-muted">{{ $fmt($count) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="rounded-xl bg-[#253746] p-5 text-white shadow-sm">
                <p class="text-sm font-bold">Besoin d'aide ?</p>
                <p class="mt-2 text-xs leading-relaxed text-gray-200">
                    Vous cherchez un ouvrage particulier ou une information ?
                </p>
                <a href="{{ auth()->check() ? route('contact.create') : route('login') }}"
                   class="mt-4 inline-block text-sm font-semibold underline underline-offset-2 hover:text-gray-200">
                    {{ auth()->check() ? 'Contacter la bibliothèque' : 'Se connecter pour contacter' }} &rarr;
                </a>
            </div>
        </aside>

        {{-- ---------- Résultats ---------- --}}
        <section aria-labelledby="results-title">
            <div class="mb-5">
                <h2 id="results-title" class="font-display text-xl font-bold">
                    {{ $activeCategory ?: 'Tous les ouvrages' }}
                </h2>
                <p class="mt-1 text-sm text-muted" aria-live="polite">
                    {{ $fmt($resultCount) }} résultat{{ $resultCount > 1 ? 's' : '' }}
                    @if($searchQuery !== '') pour « {{ $searchQuery }} » @endif
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($books as $book)
                    @php
                        $coverSrc = $book->cover_path ? asset('storage/' . $book->cover_path) : null;
                    @endphp

                    {{-- Carte entièrement cliquable (un seul lien, lecteurs d'écran = 1 stop) --}}
                    <article class="group relative flex flex-col overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm
                                    transition duration-200 focus-within:ring-2 focus-within:ring-navy
                                    hover:-translate-y-1 hover:shadow-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0">

                        {{-- Couverture --}}
                        <div class="flex h-60 items-center justify-center overflow-hidden bg-[#EFEBE3] p-5">
                            @if($coverSrc)
                                <img src="{{ $coverSrc }}" alt="" loading="lazy" decoding="async"
                                     class="h-full max-w-full rounded-sm object-contain shadow-md transition duration-300
                                            group-hover:scale-105 motion-reduce:transform-none">
                            @else
                                <div class="cover flex h-full w-32 items-center justify-center p-3 text-center {{ $tints[$loop->index % 4] }}"
                                     aria-hidden="true">
                                    {{ $book->title }}
                                </div>
                            @endif
                        </div>

                        {{-- Informations --}}
                        <div class="flex flex-1 flex-col gap-2 p-4">
                            @if($book->category)
                                <span class="eyebrow">{{ $book->category }}</span>
                            @endif

                            <h3 class="line-clamp-2 min-h-[2.75rem] font-display text-lg font-bold leading-snug">
                                <a href="{{ route('books.show', $book) }}"
                                   class="after:absolute after:inset-0 after:content-[''] focus:outline-none">
                                    {{ $book->title }}
                                </a>
                            </h3>

                            <p class="line-clamp-1 text-sm text-muted">
                                {{ $book->author ?: 'Auteur non renseigné' }}
                            </p>

                            <div class="mt-1">
                                @if($book->is_available)
                                    <span class="badge-ok badge-dot">Disponible</span>
                                @else
                                    <span class="badge-off badge-dot">Indisponible</span>
                                @endif
                            </div>

                            <div class="mt-auto flex items-center justify-between border-t border-gray-100 pt-4 text-sm font-semibold text-navy
                                        transition group-hover:text-terra" aria-hidden="true">
                                <span>Consulter l'ouvrage</span>
                                <span class="transition group-hover:translate-x-1 motion-reduce:transform-none">&rarr;</span>
                            </div>
                        </div>
                    </article>

                @empty
                    <div class="col-span-full rounded-xl bg-white px-5 py-14 text-center shadow-sm">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#F1EEE7] text-muted">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2V5z"/><path d="M4 19a2 2 0 012-2h13"/>
                            </svg>
                        </span>
                        <h3 class="mt-4 font-display text-xl font-bold">Aucun ouvrage trouvé</h3>
                        <p class="mt-2 text-sm text-muted">Essayez une autre recherche ou choisissez une autre catégorie.</p>
                        <a href="{{ route('books.index') }}" class="btn btn-outline mt-6 inline-flex">Voir tous les ouvrages</a>
                    </div>
                @endforelse
            </div>

            {{-- Pagination : affichée seulement si le controller utilise ->paginate() --}}
            @if($isPaginated && $books->hasPages())
                <div class="mt-8">{{ $books->withQueryString()->links() }}</div>
            @endif
        </section>
    </div>

    <script>
        // Raccourci clavier : "/" place le curseur dans la recherche
        document.addEventListener('keydown', function (e) {
            var tag = (document.activeElement.tagName || '').toLowerCase();
            if (e.key === '/' && !['input', 'textarea', 'select'].includes(tag)) {
                e.preventDefault();
                document.getElementById('q').focus();
            }
        });
    </script>
@endsection