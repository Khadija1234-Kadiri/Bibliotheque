@extends('layouts.app')

@section('title', 'Créer un compte – BiblioTech')

@section('content')
    <div class="mx-auto max-w-md py-6 sm:py-10">

        {{-- ========== En-tête ========== --}}
        <header class="mb-6 text-center">
            
            <h1 class="font-display text-3xl font-bold">Créez votre compte</h1>
            <p class="mt-2 text-sm text-muted">Un compte gratuit pour télécharger les livres et contacter l'administration.</p>
        </header>

        {{-- ========== Carte du formulaire ========== --}}
        <div class="rounded-xl border border-gray-200 bg-white p-7 shadow-sm">
            <form method="POST" action="{{ route('register') }}" id="register-form" class="space-y-5">
                @csrf

                {{-- Nom --}}
                <div>
                    <label for="name" class="label">Nom</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>
                        <input id="name" type="text" name="name" value="{{ old('name') }}"
                               placeholder="Votre nom" autocomplete="name" required autofocus
                               class="field pl-10 {{ $errors->has('name') ? 'border-[#E13648]' : '' }}">
                    </div>
                    @error('name') <p class="err">{{ $message }}</p> @enderror
                </div>

                {{-- E-mail --}}
                <div>
                    <label for="email" class="label">Adresse e-mail</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               placeholder="vous@bibliotheque.fr" autocomplete="email" required
                               class="field pl-10 {{ $errors->has('email') ? 'border-[#E13648]' : '' }}">
                    </div>
                    @error('email') <p class="err">{{ $message }}</p> @enderror
                </div>

                {{-- Mot de passe --}}
                <div>
                    <label for="password" class="label">Mot de passe</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                        <input id="password" type="password" name="password"
                               placeholder="Créez un mot de passe" autocomplete="new-password" required
                               class="field pl-10 pr-10 {{ $errors->has('password') ? 'border-[#E13648]' : '' }}">
                        <button type="button" data-toggle-password="password" aria-label="Afficher le mot de passe"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>

                    {{-- Indicateur de robustesse --}}
                    <div class="mt-2 flex items-center gap-3">
                        <div class="flex flex-1 gap-1" aria-hidden="true">
                            <span class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></span>
                            <span class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></span>
                            <span class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></span>
                            <span class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></span>
                        </div>
                        <span id="strength-label" class="w-16 text-right text-xs text-muted" aria-live="polite">8 car. min.</span>
                    </div>

                    @error('password') <p class="err">{{ $message }}</p> @enderror
                </div>

                {{-- Confirmation --}}
                <div>
                    <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               placeholder="Saisissez-le une seconde fois" autocomplete="new-password" required
                               class="field pl-10 pr-10">
                        <button type="button" data-toggle-password="password_confirmation" aria-label="Afficher le mot de passe"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <p id="match-msg" class="err hidden" aria-live="polite">Les mots de passe ne correspondent pas.</p>
                </div>

                <button id="register-btn" type="submit" class="btn btn-primary w-full">Créer mon compte &rarr;</button>
            </form>

            <p class="mt-6 text-center text-sm text-muted">
                Déjà un compte ?
                <a href="{{ route('login') }}" class="font-semibold text-navy underline underline-offset-2">Se connecter</a>
            </p>
        </div>

        <p class="mt-5 flex items-center justify-center gap-2 text-xs text-muted">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
            Vos données restent confidentielles.
        </p>
    </div>

    <script>
        (function () {
            var pwd     = document.getElementById('password');
            var confirm = document.getElementById('password_confirmation');
            var bars    = document.querySelectorAll('.strength-bar');
            var label   = document.getElementById('strength-label');
            var match   = document.getElementById('match-msg');

            // Afficher / masquer les mots de passe
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var input = document.getElementById(btn.dataset.togglePassword);
                    var visible = input.type === 'text';
                    input.type = visible ? 'password' : 'text';
                    btn.setAttribute('aria-label', visible ? 'Afficher le mot de passe' : 'Masquer le mot de passe');
                });
            });

            // Robustesse du mot de passe (indicatif, le controller reste l'autorité)
            var levels = [
                { text: '8 car. min.', color: 'bg-gray-200' },
                { text: 'Faible',      color: 'bg-red-500' },
                { text: 'Moyen',       color: 'bg-orange-400' },
                { text: 'Bon',         color: 'bg-yellow-400' },
                { text: 'Fort',        color: 'bg-green-600' }
            ];
            var colors = levels.map(function (l) { return l.color; });

            function score(v) {
                if (!v) return 0;
                var s = 1;
                if (v.length >= 8) s++;
                if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
                if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) s++;
                return v.length < 8 ? Math.min(s, 1) : Math.min(s, 4);
            }

            pwd.addEventListener('input', function () {
                var s = score(pwd.value);
                bars.forEach(function (bar, i) {
                    bar.classList.remove.apply(bar.classList, colors);
                    bar.classList.add(i < s ? levels[s].color : 'bg-gray-200');
                });
                label.textContent = levels[s].text;
                checkMatch();
            });

            // Vérification de la confirmation
            function checkMatch() {
                var bad = confirm.value.length > 0 && confirm.value !== pwd.value;
                match.classList.toggle('hidden', !bad);
                confirm.classList.toggle('border-[#E13648]', bad);
            }
            confirm.addEventListener('input', checkMatch);

            // Évite le double envoi
            document.getElementById('register-form').addEventListener('submit', function (e) {
                if (confirm.value !== pwd.value) { e.preventDefault(); checkMatch(); confirm.focus(); return; }
                var btn = document.getElementById('register-btn');
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
                btn.textContent = 'Création du compte…';
            });
        })();
    </script>
@endsection