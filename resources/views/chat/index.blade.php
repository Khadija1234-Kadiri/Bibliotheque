@extends('layouts.app')

@section('title', "Chat avec l'administration – BiblioTech")

@section('content')
    <div class="mx-auto max-w-3xl">

        {{-- ========== Fil d'Ariane ========== --}}
        <nav class="text-sm text-muted" aria-label="Fil d'Ariane">
            <a href="{{ route('books.index') }}" class="hover:underline">Catalogue</a>
            <span class="mx-2">/</span>
            <span>Chat</span>
        </nav>

        <header class="mt-4">
            <p class="eyebrow mb-2">Discussion directe</p>
            <h1 class="font-display text-4xl font-bold">Chat avec l'administration</h1>
        </header>

        {{-- ========== Fenêtre de chat ========== --}}
        <div class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            {{-- En-tête de la conversation --}}
            <div class="flex items-center gap-3 border-b border-gray-100 bg-[#C85A32] px-5 py-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-navy text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2V5z"/><path d="M4 19a2 2 0 012-2h13"/></svg>
                </span>
                <div>
                    <p class="text-sm font-bold">Administration BiblioTech</p>
                    <p class="text-xs text-cream">Conversation privée</p>
                </div>
            </div>

            {{-- Messages --}}
            <div id="chat-messages" class="h-[55vh] min-h-[320px] space-y-3 overflow-y-auto bg-white px-5 py-5">
                @php $lastDate = null; @endphp

                @forelse($messages as $message)
                    @php
                        $mine    = $message->sender_id === auth()->id();
                        $date    = $message->created_at?->format('d/m/Y');
                        $time    = $message->created_at?->format('H:i');
                    @endphp

                    {{-- Séparateur de date --}}
                    @if($date && $date !== $lastDate)
                        <div class="flex items-center gap-3 py-2 text-xs text-muted">
                            <span class="h-px flex-1 bg-gray-100"></span>
                            <span>{{ $date === now()->format('d/m/Y') ? "Aujourd'hui" : $date }}</span>
                            <span class="h-px flex-1 bg-gray-100"></span>
                        </div>
                        @php $lastDate = $date; @endphp
                    @endif

                    <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[80%] sm:max-w-md">
                            <div class="whitespace-pre-line break-words px-4 py-2.5 text-sm
                                        {{ $mine
                                            ? 'rounded-2xl rounded-br-sm bg-navy text-white'
                                            : 'rounded-2xl rounded-bl-sm bg-[#F1EEE7] text-ink' }}">{{ $message->body }}</div>

                            @if($time)
                                <p class="mt-1 text-[11px] text-muted {{ $mine ? 'text-right' : 'text-left' }}">{{ $time }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="flex h-full flex-col items-center justify-center text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#F1EEE7] text-muted">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z"/></svg>
                        </span>
                        <p class="mt-3 text-sm font-semibold">Aucun message pour le moment</p>
                        <p class="mt-1 text-sm text-muted">Écrivez-nous ci-dessous pour démarrer la conversation.</p>
                    </div>
                @endforelse
            </div>

            {{-- Zone de saisie --}}
            <form method="POST" action="{{ route('chat.store') }}" class="border-t border-gray-100 bg-white px-5 py-4">
                @csrf
                <div class="flex items-center gap-3">
                    <input id="chat-input" type="text" name="body" required maxlength="2000"
                           placeholder="Écrire un message…" aria-label="Votre message"
                           autocomplete="off" class="field flex-1">

                    <button id="chat-send" type="submit" class="btn btn-primary">
                        Envoyer <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
                @error('body') <p class="err mt-2">{{ $message }}</p> @enderror
            </form>
        </div>

        {{-- Alternative --}}
        <p class="mt-5 text-center text-sm text-muted">
            Votre demande est détaillée ?
            <a href="{{ route('contact.create') }}" class="font-semibold text-navy underline hover:text-ink">
                Écrivez-nous via le formulaire de contact
            </a>
        </p>
    </div>

    <script>
        (function () {
            // Se placer sur le dernier message à l'ouverture
            var box = document.getElementById('chat-messages');
            box.scrollTop = box.scrollHeight;

            // Focus automatique sur le champ de saisie
            var input = document.getElementById('chat-input');
            if (input && !input.value) input.focus();

            // Évite le double envoi
            var form = input.closest('form');
            var btn  = document.getElementById('chat-send');
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });
        })();
    </script>
@endsection