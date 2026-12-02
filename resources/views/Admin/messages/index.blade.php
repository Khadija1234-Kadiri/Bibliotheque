@extends('layouts.app')

@section('title', 'Messages – BiblioTech')

@section('content')
    @php
        // Compatible ->get() et ->paginate()
        $list        = method_exists($messages, 'getCollection') ? $messages->getCollection() : $messages;
        $totalCount  = $list->count();
        $unreadCount = $list->where('is_read', false)->count();
        $contactCount = $list->filter(fn ($m) => filled($m->subject))->count();
        $chatCount    = $totalCount - $contactCount;
    @endphp

    {{-- ========== En-tête ========== --}}
    <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="eyebrow mb-2">Administration</p>
            <h1 class="font-display text-3xl font-bold sm:text-4xl">Messages</h1>
            <p class="mt-2 max-w-xl text-sm text-muted">
                Boîte de réception : messages envoyés par les membres de la bibliothèque.
            </p>
        </div>

        <div class="flex gap-3">
            <div class="rounded-xl bg-white px-5 py-3 shadow-sm">
                <p class="text-xs text-muted">Non lus</p>
                <p class="text-2xl font-bold tabular-nums {{ $unreadCount ? 'text-terra' : 'text-navy' }}">{{ $unreadCount }}</p>
            </div>
            <div class="rounded-xl bg-white px-5 py-3 shadow-sm">
                <p class="text-xs text-muted">Total</p>
                <p class="text-2xl font-bold tabular-nums text-navy">{{ $totalCount }}</p>
            </div>
        </div>
    </header>

    @if(session('success') || session('status'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') ?? session('status') }}</span>
        </div>
    @endif

    {{-- ========== Filtres ========== --}}
    @if($totalCount)
        <div class="mt-8 flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Filtrer les messages">
            @foreach([
                ['all',     'Tous',    $totalCount],
                ['unread',  'Non lus', $unreadCount],
                ['contact', 'Contact', $contactCount],
                ['chat',    'Chat',    $chatCount],
            ] as [$key, $label, $count])
                <button type="button" role="tab" data-filter="{{ $key }}"
                        aria-selected="{{ $key === 'all' ? 'true' : 'false' }}"
                        class="filter-btn whitespace-nowrap rounded-full px-4 py-1.5 text-sm ring-1 transition
                               {{ $key === 'all' ? 'bg-navy text-white ring-navy' : 'bg-white text-ink ring-gray-200 hover:ring-navy' }}">
                    {{ $label }}
                    <span class="ml-1 text-xs tabular-nums opacity-70">{{ $count }}</span>
                </button>
            @endforeach
        </div>
    @endif

    {{-- ========== Liste ========== --}}
    <div id="messages-list" class="mt-5 space-y-4">
        @forelse ($messages as $message)
            @php
                $isContact  = filled($message->subject);
                $senderName = $message->sender?->name ?? 'Utilisateur supprimé';
                $hasError   = old('message_id') == $message->id && $errors->has('body');
            @endphp

            <article data-message
                     data-read="{{ $message->is_read ? '1' : '0' }}"
                     data-type="{{ $isContact ? 'contact' : 'chat' }}"
                     class="relative rounded-xl border bg-white p-5 shadow-sm sm:p-6
                            {{ $message->is_read ? 'border-gray-200' : 'border-terra/40 border-l-4 border-l-terra' }}">

                {{-- Ligne du haut : expéditeur + date --}}
                <div class="flex items-start justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy text-sm font-bold text-white">
                            {{ mb_strtoupper(mb_substr($senderName, 0, 1)) }}
                        </span>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <strong class="truncate text-sm">{{ $senderName }}</strong>
                                <span class="{{ $isContact ? 'badge-admin' : 'badge-member' }}">{{ $isContact ? 'Contact' : 'Chat' }}</span>
                                @unless($message->is_read)
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-terra">
                                        <span class="h-2 w-2 rounded-full bg-terra" aria-hidden="true"></span> Nouveau
                                    </span>
                                @endunless
                            </div>
                            <p class="truncate text-xs text-muted">{{ $message->sender?->email ?? 'E-mail indisponible' }}</p>
                        </div>
                    </div>

                    <time datetime="{{ $message->created_at?->toIso8601String() }}"
                          class="shrink-0 font-mono text-xs text-muted">
                        {{ $message->created_at?->format('d/m/Y à H:i') }}
                    </time>
                </div>

                {{-- Contenu --}}
                <div class="mt-4 sm:pl-[52px]">
                    @if($isContact)
                        <h3 class="font-display text-lg font-bold">{{ $message->subject }}</h3>
                    @endif

                    <p class="mt-1 whitespace-pre-line break-words leading-relaxed">{{ $message->body }}</p>

                    {{-- Barre d'actions --}}
                    <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-4">
                        <button type="button" data-reply-toggle="{{ $message->id }}"
                                aria-expanded="{{ $hasError ? 'true' : 'false' }}"
                                aria-controls="reply-form-{{ $message->id }}"
                                class="btn btn-primary btn-sm">
                            Répondre
                        </button>

                        @if($message->is_read)
                            <span class="inline-flex items-center gap-1 text-sm font-semibold text-[#0F6B41]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                                Lu
                            </span>
                        @else
                            <form action="{{ route('admin.messages.read', $message) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm font-medium text-navy underline underline-offset-2 hover:text-ink">
                                    Marquer comme lu
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Formulaire de réponse (replié par défaut) --}}
                    <form id="reply-form-{{ $message->id }}"
                          action="{{ route('admin.messages.reply', $message) }}" method="POST"
                          class="mt-4 space-y-3 {{ $hasError ? '' : 'hidden' }}">
                        @csrf
                        <input type="hidden" name="message_id" value="{{ $message->id }}">

                        <label for="reply-{{ $message->id }}" class="label">Votre réponse à {{ $senderName }}</label>
                        <textarea id="reply-{{ $message->id }}" name="body" rows="3" required maxlength="2000"
                                  placeholder="Visible dans le chat du membre…"
                                  class="field resize-y">{{ $hasError ? old('body') : '' }}</textarea>

                        @if($hasError)
                            <p class="err">{{ $errors->first('body') }}</p>
                        @endif

                        <div class="flex items-center gap-3">
                            <button type="submit" class="btn btn-primary btn-sm">Envoyer la réponse</button>
                            <button type="button" data-reply-cancel="{{ $message->id }}" class="text-sm text-muted hover:text-ink">Annuler</button>
                        </div>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-xl bg-white px-5 py-14 text-center shadow-sm">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#F1EEE7] text-muted">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>
                    </svg>
                </span>
                <h3 class="mt-4 font-display text-xl font-bold">Aucun message reçu</h3>
                <p class="mt-2 text-sm text-muted">Les messages des membres apparaîtront ici.</p>
            </div>
        @endforelse

        {{-- Aucun résultat pour le filtre choisi --}}
        <div id="filter-empty" class="hidden rounded-xl bg-white px-5 py-10 text-center text-sm text-muted shadow-sm">
            Aucun message dans cette catégorie.
        </div>
    </div>

    @if(method_exists($messages, 'links') && method_exists($messages, 'hasPages') && $messages->hasPages())
        <div class="mt-8">{{ $messages->links() }}</div>
    @endif

    <script>
        (function () {
            // ----- Réponse repliable -----
            function setReply(id, open) {
                var form = document.getElementById('reply-form-' + id);
                var btn  = document.querySelector('[data-reply-toggle="' + id + '"]');
                form.classList.toggle('hidden', !open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) document.getElementById('reply-' + id).focus();
            }

            document.querySelectorAll('[data-reply-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var id = btn.dataset.replyToggle;
                    setReply(id, btn.getAttribute('aria-expanded') !== 'true');
                });
            });
            document.querySelectorAll('[data-reply-cancel]').forEach(function (btn) {
                btn.addEventListener('click', function () { setReply(btn.dataset.replyCancel, false); });
            });

            // ----- Filtres (côté navigateur) -----
            var buttons  = document.querySelectorAll('.filter-btn');
            var messages = document.querySelectorAll('[data-message]');
            var emptyMsg = document.getElementById('filter-empty');

            buttons.forEach(function (b) {
                b.addEventListener('click', function () {
                    var f = b.dataset.filter, visible = 0;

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

                    messages.forEach(function (m) {
                        var show = f === 'all'
                                || (f === 'unread' && m.dataset.read === '0')
                                || m.dataset.type === f;
                        m.classList.toggle('hidden', !show);
                        if (show) visible++;
                    });

                    emptyMsg.classList.toggle('hidden', visible !== 0);
                });
            });
        })();
    </script>
@endsection