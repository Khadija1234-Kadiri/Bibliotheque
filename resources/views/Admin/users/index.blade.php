@extends('layouts.app')

@section('title', 'Utilisateurs – BiblioTech')

@section('content')
    @php
        $list        = method_exists($users, 'getCollection') ? $users->getCollection() : $users;
        $totalCount  = $list->count();
        $adminCount  = $list->where('role', 'admin')->count();
        $memberCount = $totalCount - $adminCount;
    @endphp

    {{-- ========== En-tête ========== --}}
    <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow mb-2">Administration</p>
            <h1 class="font-display text-3xl font-bold sm:text-4xl">Utilisateurs</h1>
            <p class="mt-2 text-sm text-muted">Gérez les comptes inscrits sur BiblioTech.</p>
        </div>

        <div class="flex gap-3">
            <div class="rounded-xl bg-white px-5 py-3 shadow-sm">
                <p class="text-xs text-muted">Membres</p>
                <p class="text-2xl font-bold tabular-nums text-navy">{{ $memberCount }}</p>
            </div>
            <div class="rounded-xl bg-white px-5 py-3 shadow-sm">
                <p class="text-xs text-muted">Administrateurs</p>
                <p class="text-2xl font-bold tabular-nums text-navy">{{ $adminCount }}</p>
            </div>
        </div>
    </header>

    @if(session('success') || session('status'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') ?? session('status') }}</span>
        </div>
    @endif

    {{-- ========== Liste ========== --}}
    <section class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="font-display text-xl font-bold">Liste des utilisateurs</h2>
                <p id="users-count" class="mt-1 text-sm text-muted">{{ $totalCount }} utilisateur(s)</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                {{-- Filtre par rôle --}}
                <div class="flex gap-2" role="tablist" aria-label="Filtrer par rôle">
                    @foreach([['all', 'Tous'], ['member', 'Membres'], ['admin', 'Admins']] as [$key, $label])
                        <button type="button" role="tab" data-role-filter="{{ $key }}"
                                aria-selected="{{ $key === 'all' ? 'true' : 'false' }}"
                                class="role-btn whitespace-nowrap rounded-full px-4 py-1.5 text-sm ring-1 transition
                                       {{ $key === 'all' ? 'bg-navy text-white ring-navy' : 'bg-white text-ink ring-gray-200 hover:ring-navy' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Recherche --}}
                <div class="relative w-full sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <input id="users-filter" type="search" placeholder="Nom ou e-mail…"
                           aria-label="Rechercher un utilisateur" class="field w-full pl-10">
                </div>
            </div>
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
                <tbody id="users-body" class="divide-y divide-line">
                    @forelse ($users as $user)
                        @php $isAdmin = $user->role === 'admin'; @endphp
                        <tr data-user
                            data-role="{{ $isAdmin ? 'admin' : 'member' }}"
                            data-search="{{ mb_strtolower($user->name . ' ' . $user->email) }}">

                            

                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-sm font-bold text-white" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold">
                                            {{ $user->name }}
                                            @if($user->id === auth()->id())
                                                <span class="ml-1 text-xs font-normal text-muted">(vous)</span>
                                            @endif
                                        </p>
                                        <p class="truncate text-sm text-muted">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="td">
                                @if ($isAdmin)
                                    <span class="badge-admin">Administrateur</span>
                                @else
                                    <span class="badge-member">Membre</span>
                                @endif
                            </td>

                            <td class="td hidden font-mono text-xs text-muted sm:table-cell">
                                {{ $user->created_at?->format('d/m/Y') }}
                            </td>

                            <td class="td whitespace-nowrap text-right">
                                @if (!$isAdmin && $user->id !== auth()->id())
                                    <button type="button" class="btn btn-danger btn-sm"
                                            data-delete-url="{{ route('admin.users.destroy', $user) }}"
                                            data-delete-title="Supprimer le compte de {{ $user->name }} ?"
                                            data-delete-text="Cette action est définitive. Les données de ce compte seront supprimées.">
                                        Supprimer
                                    </button>
                                @else
                                    <span class="inline-flex items-center gap-1 text-sm text-muted">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                                        Protégé
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-muted">Aucun utilisateur trouvé.</td></tr>
                    @endforelse

                    <tr id="users-no-match" class="hidden">
                        <td colspan="5" class="py-10 text-center text-muted">Aucun utilisateur ne correspond à votre recherche.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if(method_exists($users, 'hasPages') && $users->hasPages())
            <div class="mt-6">{{ $users->links() }}</div>
        @endif
    </section>

    {{-- ========== Fenêtre de confirmation ========== --}}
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
            // ----- Confirmation de suppression -----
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

            // ----- Recherche + filtre par rôle (côté navigateur) -----
            var input   = document.getElementById('users-filter');
            var rows    = document.querySelectorAll('[data-user]');
            var buttons = document.querySelectorAll('.role-btn');
            var noMatch = document.getElementById('users-no-match');
            var counter = document.getElementById('users-count');
            var role    = 'all';

            function apply() {
                var q = input.value.trim().toLowerCase(), visible = 0;
                rows.forEach(function (r) {
                    var show = (role === 'all' || r.dataset.role === role) && r.dataset.search.indexOf(q) !== -1;
                    r.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                noMatch.classList.toggle('hidden', visible !== 0 || rows.length === 0);
                counter.textContent = visible + ' utilisateur(s)';
            }

            input.addEventListener('input', apply);

            buttons.forEach(function (b) {
                b.addEventListener('click', function () {
                    role = b.dataset.roleFilter;
                    buttons.forEach(function (x) {
                        var on = x === b;
                        x.setAttribute('aria-selected', on ? 'true' : 'false');
                        x.classList.toggle('bg-navy', on);
                        x.classList.toggle('text-white', on);
                        x.classList.toggle('ring-navy', on);
                        x.classList.toggle('bg-white', !on);
                        x.classList.toggle('text-ink', !on);
                        x.classList.toggle('ring-gray-200', !on);
                    });
                    apply();
                });
            });
        })();
    </script>
@endsection