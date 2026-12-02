@extends('layouts.app')

@section('title', 'Tableau de bord – BiblioTech')

@section('content')
    @php
        $membersCount        = $membersCount ?? 0;
        $booksCount          = $booksCount ?? $books->count();
        $unreadMessagesCount = $unreadMessagesCount ?? 0;

        $messagesUrl = Route::has('admin.messages.index') ? route('admin.messages.index') : null;
        $usersUrl    = Route::has('admin.users.index') ? route('admin.users.index') : null;
    @endphp

    {{-- ========== En-tête ========== --}}
    <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow mb-2">Administration</p>
            <h1 class="font-display text-3xl font-bold sm:text-4xl">Tableau de bord</h1>
            <p class="mt-2 text-sm text-muted">Bonjour {{ auth()->user()->name }}, voici l'état de votre bibliothèque.</p>
        </div>

        <a href="{{ route('admin.books.create') }}" class="btn btn-primary self-start sm:self-auto">+ Ajouter un livre</a>
    </header>

    @if(session('success') || session('status'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') ?? session('status') }}</span>
        </div>
    @endif

    {{-- ========== Statistiques ========== --}}
    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3">

        {{-- Membres --}}
        <a @if($usersUrl) href="{{ $usersUrl }}" @endif
           class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F1EEE7] text-navy">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0113 0"/><path d="M16 4.5a3.5 3.5 0 010 7M18 14.5a6 6 0 013.5 5.5"/></svg>
            </span>
            <div>
                <p class="eyebrow">Membres</p>
                <p class="mt-1 font-display text-3xl font-bold tabular-nums">{{ number_format($membersCount, 0, ',', ' ') }}</p>
            </div>
        </a>

        {{-- Livres --}}
        <a href="#catalogue"
           class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F1EEE7] text-navy">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2V5z"/><path d="M4 19a2 2 0 012-2h13"/></svg>
            </span>
            <div>
                <p class="eyebrow">Livres</p>
                <p class="mt-1 font-display text-3xl font-bold tabular-nums">{{ number_format($booksCount, 0, ',', ' ') }}</p>
            </div>
        </a>

        {{-- Messages non lus --}}
        <a @if($messagesUrl) href="{{ $messagesUrl }}" @endif
           class="group flex items-center gap-4 rounded-xl border bg-white p-5 shadow-sm transition hover:shadow-md
                  {{ $unreadMessagesCount > 0 ? 'border-terra/50 border-l-4 border-l-terra' : 'border-gray-200' }}">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $unreadMessagesCount > 0 ? 'bg-terra text-white' : 'bg-[#F1EEE7] text-navy' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
            </span>
            <div>
                <p class="eyebrow">Messages non lus</p>
                <p class="mt-1 font-display text-3xl font-bold tabular-nums {{ $unreadMessagesCount > 0 ? 'text-terra' : '' }}">{{ $unreadMessagesCount }}</p>
            </div>
        </a>
    </div>

    {{-- ========== Catalogue ========== --}}
    <section id="catalogue" class="mt-10 scroll-mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-xl font-bold">Catalogue des ouvrages</h2>
                <p id="books-count" class="mt-1 text-sm text-muted">{{ $books->count() }} ouvrage(s)</p>
            </div>

            <div class="relative w-full sm:w-72">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                <input id="books-filter" type="search" placeholder="Filtrer par titre ou auteur…"
                       aria-label="Filtrer les livres" class="field w-full pl-10">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-line">
                        <th class="th">Titre</th>
                        <th class="th hidden md:table-cell">Catégorie</th>
                        <th class="th">Statut</th>
                        <th class="th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="books-body" class="divide-y divide-line">
                    @forelse($books as $book)
                        <tr data-search="{{ mb_strtolower($book->title . ' ' . $book->author . ' ' . $book->category) }}">
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    @if($book->cover_path)
                                        <img src="{{ asset('storage/' . $book->cover_path) }}" alt="" loading="lazy"
                                             class="h-12 w-9 shrink-0 rounded-sm bg-[#EFEBE3] object-cover shadow-sm">
                                    @else
                                        <span class="flex h-12 w-9 shrink-0 items-center justify-center rounded-sm bg-navy text-xs font-bold text-white" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold">{{ $book->title }}</p>
                                        <p class="truncate text-sm text-muted">{{ $book->author }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="td hidden text-sm text-muted md:table-cell">{{ $book->category ?: '—' }}</td>
                            <td class="td">
                                @if($book->is_available)
                                    <span class="badge-ok badge-dot">Disponible</span>
                                @else
                                    <span class="badge-off badge-dot">Indisponible</span>
                                @endif
                            </td>
                            <td class="td whitespace-nowrap text-right">
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline btn-sm">Modifier</a>
                                <button type="button" class="btn btn-danger btn-sm"
                                        data-delete-url="{{ route('admin.books.destroy', $book) }}"
                                        data-delete-title="Supprimer « {{ $book->title }} » ?"
                                        data-delete-text="Cet ouvrage sera retiré du catalogue.">
                                    Supprimer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr data-empty><td colspan="4" class="py-10 text-center text-muted">Aucun livre enregistré.</td></tr>
                    @endforelse

                    <tr id="books-no-match" class="hidden"><td colspan="4" class="py-10 text-center text-muted">Aucun livre ne correspond à votre recherche.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- ========== Utilisateurs (si fournis par le controller) ========== --}}
    @isset($users)
        <section class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                <h2 class="font-display text-xl font-bold">Utilisateurs</h2>
                @if($usersUrl)
                    <a href="{{ $usersUrl }}" class="text-sm font-semibold text-navy underline underline-offset-2 hover:text-ink">Voir tous les comptes &rarr;</a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="th">Utilisateur</th>
                            <th class="th">Rôle</th>
                            <th class="th hidden sm:table-cell">Inscrit le</th>
                            <th class="th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($users as $user)
                            <tr>
                                <td class="td">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-sm font-bold text-white" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold">{{ $user->name }}</p>
                                            <p class="truncate text-sm text-muted">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td">
                                    @if($user->role === 'admin')
                                        <span class="badge-admin">Administrateur</span>
                                    @else
                                        <span class="badge-member">Membre</span>
                                    @endif
                                </td>
                                <td class="td hidden font-mono text-xs text-muted sm:table-cell">{{ $user->created_at?->format('d/m/Y') }}</td>
                                <td class="td whitespace-nowrap text-right">
                                    @if($user->role !== 'admin' && $user->id !== auth()->id())
                                        <button type="button" class="btn btn-danger btn-sm"
                                                data-delete-url="{{ route('admin.users.destroy', $user) }}"
                                                data-delete-title="Supprimer le compte de {{ $user->name }} ?"
                                                data-delete-text="Cette action est définitive.">
                                            Supprimer
                                        </button>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-10 text-center text-muted">Aucun utilisateur.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endisset

    {{-- ========== Fenêtre de confirmation (partagée) ========== --}}
    <dialog id="delete-dialog" class="w-full max-w-md rounded-xl p-0 shadow-xl backdrop:bg-black/40">
        <form id="delete-form" method="POST" class="p-7">
            @csrf
            @method('DELETE')

            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-red-100 text-[#E13648]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
            </span>

            <h3 id="delete-title" class="mt-4 font-display text-xl font-bold"></h3>
            <p id="delete-text" class="mt-2 text-sm text-muted"></p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="delete-cancel" class="btn btn-outline">Annuler</button>
                <button type="submit" class="btn btn-danger">Oui, supprimer</button>
            </div>
        </form>
    </dialog>

    <script>
        (function () {
            // ----- Confirmation de suppression (livres + utilisateurs) -----
            var dialog = document.getElementById('delete-dialog');
            var form   = document.getElementById('delete-form');

            document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.action = btn.dataset.deleteUrl;
                    document.getElementById('delete-title').textContent = btn.dataset.deleteTitle;
                    document.getElementById('delete-text').textContent  = btn.dataset.deleteText;
                    dialog.showModal();
                });
            });
            document.getElementById('delete-cancel').addEventListener('click', function () { dialog.close(); });
            dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });

            // ----- Filtre des livres (côté navigateur) -----
            var input   = document.getElementById('books-filter');
            var rows    = document.querySelectorAll('#books-body tr[data-search]');
            var noMatch = document.getElementById('books-no-match');
            var counter = document.getElementById('books-count');

            input.addEventListener('input', function () {
                var q = input.value.trim().toLowerCase(), visible = 0;
                rows.forEach(function (r) {
                    var show = r.dataset.search.indexOf(q) !== -1;
                    r.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                noMatch.classList.toggle('hidden', visible !== 0 || rows.length === 0);
                counter.textContent = visible + ' ouvrage(s)';
            });
        })();
    </script>
@endsection