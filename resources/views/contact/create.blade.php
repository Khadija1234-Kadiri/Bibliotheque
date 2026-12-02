@extends('layouts.app')

@section('title', "Contacter l'administration – BiblioTech")

@section('content')
    @php
        // $book est optionnel : renseigné quand on arrive depuis la fiche d'un livre
        $book = $book ?? null;
        $defaultSubject = $book ? "À propos de « {$book->title} »" : '';
    @endphp

    {{-- ========== Fil d'Ariane ========== --}}
    <nav class="text-sm text-muted" aria-label="Fil d'Ariane">
        <a href="{{ route('books.index') }}" class="hover:underline">Catalogue</a>
        <span class="mx-2">/</span>
        <span>Contact</span>
    </nav>

    {{-- ========== En-tête ========== --}}
    <header class="mt-4 max-w-2xl">
        <p class="eyebrow mb-2">Besoin d'aide ?</p>
        <h1 class="font-display text-4xl font-bold">Contacter l'administration</h1>
        <p class="mt-3 text-muted">
            Une question sur un livre, un fichier manquant, une suggestion ?
            Écrivez-nous, nous vous répondrons par e-mail.
        </p>
    </header>

    @if(session('success') || session('status'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') ?? session('status') }}</span>
        </div>
    @endif

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[1fr_320px]">

        {{-- ========== Formulaire ========== --}}
        <form id="contact-form" method="POST" action="{{ route('contact.store') }}"
              class="space-y-6 rounded-xl border border-gray-200 bg-white p-7 shadow-sm">
            @csrf

            @if($book)
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                {{-- Livre concerné --}}
                <div class="flex items-center gap-3 rounded-lg border border-line border-l-4 border-l-terra bg-[#F6F2EA] px-4 py-3">
                    <svg class="h-5 w-5 shrink-0 text-terra" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2V5z"/><path d="M4 19a2 2 0 012-2h13"/></svg>
                    <div class="min-w-0 text-sm">
                        <p class="text-xs uppercase tracking-wide text-muted">Livre concerné</p>
                        <p class="truncate font-semibold">{{ $book->title }}</p>
                    </div>
                </div>
            @endif

            {{-- Sujet --}}
            <div>
                <label for="subject" class="label">Sujet</label>
                <input id="subject" type="text" name="subject"
                       value="{{ old('subject', $defaultSubject) }}"
                       required maxlength="150" placeholder="Objet de votre message" class="field">
                @error('subject') <p class="err">{{ $message }}</p> @enderror
            </div>

            {{-- Message --}}
            <div>
                <div class="flex items-baseline justify-between">
                    <label for="message" class="label">Message</label>
                    <span id="message-count" class="text-xs text-muted">0 / 5000</span>
                </div>
                <textarea id="message" name="message" rows="8" required maxlength="5000"
                          placeholder="Écrivez votre message…" class="field resize-y">{{ old('message') }}</textarea>
                @error('message') <p class="err">{{ $message }}</p> @enderror
            </div>

            {{-- Actions --}}
            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-100 pt-5">
                <a href="{{ url()->previous() }}" class="text-sm font-medium text-muted hover:text-ink">&larr; Annuler</a>

                <button id="submit-btn" type="submit" class="btn btn-primary">
                    Envoyer le message &rarr;
                </button>
            </div>
        </form>

        {{-- ========== Colonne latérale ========== --}}
        <aside class="space-y-5 lg:self-start">

            @auth
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Envoyé en tant que</p>
                    <div class="mt-3 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-navy text-sm font-bold text-white">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-muted">
                        Vos coordonnées sont jointes automatiquement à votre message.
                    </p>
                </div>
            @endauth

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Bon à savoir</p>
                <ul class="mt-3 space-y-3 text-sm">
                    <li class="flex gap-2">
                        <span class="text-terra">&bull;</span>
                        <span>Précisez le titre du livre pour une réponse plus rapide.</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="text-terra">&bull;</span>
                        <span>La réponse vous est envoyée par e-mail.</span>
                    </li>
                </ul>
            </div>

            {{-- Chat --}}
            <a href="{{ route('chat.index') }}"
               class="group flex items-center justify-between gap-3 rounded-xl bg-navy p-5 text-white shadow-sm transition hover:shadow-md">
                <div>
                    <p class="font-display text-base font-bold">Une réponse immédiate ?</p>
                    <p class="mt-1 text-sm text-white/80">Discutez directement dans le chat.</p>
                </div>
                <span class="text-xl transition group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </a>
        </aside>
    </div>

    <script>
        (function () {
            var textarea = document.getElementById('message');
            var counter  = document.getElementById('message-count');
            var form     = document.getElementById('contact-form');
            var btn      = document.getElementById('submit-btn');

            function updateCount() {
                counter.textContent = textarea.value.length + ' / ' + textarea.maxLength;
            }
            textarea.addEventListener('input', updateCount);
            updateCount();

            // Évite le double envoi
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
                btn.textContent = 'Envoi en cours…';
            });
        })();
    </script>
@endsection