@extends('layouts.app')

@section('title', 'Se connecter – BiblioTech')

@section('content')
    <div class="mx-auto max-w-md py-6 sm:py-10">

        {{-- ========== En-tête ========== --}}
        <header class="mb-6 text-center">
            
            <h1 class="font-display text-3xl font-bold">Heureux de vous retrouver</h1>
            <p class="mt-2 text-sm text-muted">Connectez-vous pour retrouver votre bibliothèque.</p>
        </header>

        {{-- Contexte : téléchargement d'un livre --}}
        @if(!empty($targetBookTitle))
            <div class="mb-4 flex items-start gap-3 rounded-xl border border-line border-l-4 border-l-terra bg-white px-4 py-3 text-sm shadow-sm">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-terra" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 21h14"/></svg>
                <p>Connectez-vous pour télécharger &laquo; <strong>{{ $targetBookTitle }}</strong> &raquo;.</p>
            </div>
        @endif

        {{-- Message de statut (ex. mot de passe réinitialisé) --}}
        @if(session('status'))
            <div class="mb-4 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        {{-- ========== Carte du formulaire ========== --}}
        <div class="rounded-xl border border-gray-200 bg-white p-7 shadow-sm">
            <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-5">
                @csrf

                {{-- E-mail --}}
                <div>
                    <label for="email" class="label">Adresse e-mail</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               placeholder="vous@bibliotheque.fr" autocomplete="email" required autofocus
                               class="field pl-10 {{ $errors->has('email') ? 'border-[#E13648]' : '' }}">
                    </div>
                    @error('email') <p class="err">{{ $message }}</p> @enderror
                </div>

                {{-- Mot de passe --}}
                <div>
                    <div class="flex items-baseline justify-between">
                        <label for="password" class="label">Mot de passe</label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-navy hover:underline">Mot de passe oublié ?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                        <input id="password" type="password" name="password"
                               placeholder="Saisissez votre mot de passe" autocomplete="current-password" required
                               class="field pl-10 pr-10 {{ $errors->has('password') ? 'border-[#E13648]' : '' }}">
                        <button type="button" id="toggle-password" aria-label="Afficher le mot de passe" aria-pressed="false"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password') <p class="err">{{ $message }}</p> @enderror
                </div>

                {{-- Se souvenir de moi --}}
                <label class="flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300">
                    Se souvenir de moi
                </label>

                <button id="login-btn" type="submit" class="btn btn-primary w-full">Se connecter &rarr;</button>
            </form>

            <p class="mt-6 text-center text-sm text-muted">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="font-semibold text-navy underline underline-offset-2">Créer un compte</a>
            </p>
        </div>

        <p class="mt-5 flex items-center justify-center gap-2 text-xs text-muted">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
            Connexion sécurisée
        </p>
    </div>

    <script>
        (function () {
            // Afficher / masquer le mot de passe
            var input = document.getElementById('password');
            var toggle = document.getElementById('toggle-password');
            toggle.addEventListener('click', function () {
                var visible = input.type === 'text';
                input.type = visible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', visible ? 'false' : 'true');
                toggle.setAttribute('aria-label', visible ? 'Afficher le mot de passe' : 'Masquer le mot de passe');
            });

            // Évite le double envoi
            document.getElementById('login-form').addEventListener('submit', function () {
                var btn = document.getElementById('login-btn');
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
                btn.textContent = 'Connexion…';
            });
        })();
    </script>
@endsection