@extends('layouts.app')

@section('title', 'Mon profil – BiblioTech')

@section('content')
    @php $user = auth()->user(); @endphp

    {{-- ========== Fil d'Ariane ========== --}}
    <nav class="text-sm text-muted" aria-label="Fil d'Ariane">
        <a href="{{ route('books.index') }}" class="hover:underline">Catalogue</a>
        <span class="mx-2">/</span>
        <span>Mon profil</span>
    </nav>

    {{-- ========== En-tête profil ========== --}}
    <header class="mt-4 flex items-center gap-5">
        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-navy font-display text-2xl font-bold text-white">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </span>
        <div class="min-w-0">
            <p class="eyebrow mb-1">Mon compte</p>
            <h1 class="truncate font-display text-3xl font-bold">{{ $user->name }}</h1>
            <p class="truncate text-sm text-muted">
                {{ $user->email }}
                @if($user->created_at)
                    &middot; Membre depuis le {{ $user->created_at->format('d/m/Y') }}
                @endif
            </p>
        </div>
    </header>

    {{-- Message de confirmation --}}
    @if(session('success') || session('status'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') ?? session('status') }}</span>
        </div>
    @endif

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[220px_1fr]">

        {{-- ========== Menu latéral ========== --}}
        <aside class="lg:sticky lg:top-6 lg:self-start">
            <nav class="flex gap-2 overflow-x-auto lg:flex-col lg:gap-1" aria-label="Sections du profil">
                <a href="#infos" class="whitespace-nowrap rounded-lg bg-gray-100 px-3 py-2 text-sm font-semibold">Informations</a>
                <a href="#motdepasse" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm hover:bg-gray-50">Mot de passe</a>
                <a href="#suppression" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm text-[#E13648] hover:bg-red-50">Supprimer le compte</a>
            </nav>
        </aside>

        {{-- ========== Contenu ========== --}}
        <div class="space-y-6">

            {{-- ----- Informations personnelles ----- --}}
            <section id="infos" class="scroll-mt-6 rounded-xl border border-gray-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-xl font-bold">Informations personnelles</h2>
                <p class="mt-1 text-sm text-muted">Ces informations sont jointes à vos messages à l'administration.</p>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="label">Nom</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="field">
                            @error('name') <p class="err">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="label">Adresse e-mail</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="field">
                            @error('email') <p class="err">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-gray-100 pt-5">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </section>

            {{-- ----- Mot de passe ----- --}}
            <section id="motdepasse" class="scroll-mt-6 rounded-xl border border-gray-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-xl font-bold">Mot de passe</h2>
                <p class="mt-1 text-sm text-muted">Choisissez un mot de passe long et unique.</p>

                <form method="POST" action="{{ route('profile.password.update') }}" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="label">Mot de passe actuel</label>
                        <div class="relative">
                            <input id="current_password" type="password" name="current_password" required class="field pr-10">
                            <button type="button" data-toggle-password="current_password" aria-label="Afficher le mot de passe"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('current_password') <p class="err">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="label">Nouveau mot de passe</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required class="field pr-10">
                                <button type="button" data-toggle-password="password" aria-label="Afficher le mot de passe"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-muted">Au moins 8 caractères.</p>
                            @error('password') <p class="err">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="label">Confirmation</label>
                            <div class="relative">
                                <input id="password_confirmation" type="password" name="password_confirmation" required class="field pr-10">
                                <button type="button" data-toggle-password="password_confirmation" aria-label="Afficher le mot de passe"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-gray-100 pt-5">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </section>

            {{-- ----- Zone de danger ----- --}}
            <section id="suppression" class="scroll-mt-6 rounded-xl border border-[#E13648]/40 bg-red-50/40 p-7">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-display text-xl font-bold text-[#E13648]">Supprimer mon compte</h2>
                        <p class="mt-1 text-sm text-muted">Cette action est définitive. Vos données seront supprimées.</p>
                    </div>

                    <button type="button" id="open-delete" class="btn btn-danger shrink-0">Supprimer mon compte</button>
                </div>
            </section>
        </div>
    </div>

    {{-- ========== Fenêtre de confirmation ========== --}}
    <dialog id="delete-dialog" class="w-full max-w-md rounded-xl p-0 shadow-xl backdrop:bg-black/40">
        <form method="POST" action="{{ route('profile.destroy') }}" class="p-7">
            @csrf
            @method('DELETE')

            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-red-100 text-[#E13648]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
            </span>

            <h3 class="mt-4 font-display text-xl font-bold">Supprimer définitivement votre compte ?</h3>
            <p class="mt-2 text-sm text-muted">Cette action est irréversible. Toutes vos données seront supprimées.</p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="close-delete" class="btn btn-outline">Annuler</button>
                <button type="submit" class="btn btn-danger">Oui, supprimer</button>
            </div>
        </form>
    </dialog>

    <script>
        (function () {
            // Afficher / masquer les mots de passe
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var input = document.getElementById(btn.dataset.togglePassword);
                    input.type = input.type === 'password' ? 'text' : 'password';
                });
            });

            // Fenêtre de confirmation de suppression
            var dialog = document.getElementById('delete-dialog');
            document.getElementById('open-delete').addEventListener('click', function () { dialog.showModal(); });
            document.getElementById('close-delete').addEventListener('click', function () { dialog.close(); });
            dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });
        })();
    </script>
@endsection