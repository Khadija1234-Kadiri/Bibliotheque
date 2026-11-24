@extends('layouts.app')

@section('title', 'Catalogue - BiblioTech')

@section('content')
@php $u = auth()->user(); @endphp

<style>
    :root {
        --bt-primary: #004EFD;
        --bt-dark: #212529;
        --bt-bg: #F8F9FA;
        --bt-success: #198754;
        --bt-danger: #DC3545;
        --bt-muted: #6C757D;
    }

    body {
        background-color: var(--bt-bg);
        color: var(--bt-dark);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Styles Boutons & Champs BiblioTech */
    .btn-bt-primary {
        background-color: var(--bt-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        transition: background-color 0.2s ease;
    }
    .btn-bt-primary:hover {
        background-color: #003ed8;
        color: #fff;
    }

    /* Cartes de livres selon la charte */
    .card-bibliotech {
        background-color: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-bibliotech:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* Badges de statut */
    .badge-dispo {
        background-color: rgba(25, 135, 84, 0.12);
        color: var(--bt-success);
        border-radius: 50px;
        font-weight: 600;
        padding: 6px 12px;
        font-size: 0.8rem;
    }
    .badge-indispo {
        background-color: rgba(220, 53, 69, 0.12);
        color: var(--bt-danger);
        border-radius: 50px;
        font-weight: 600;
        padding: 6px 12px;
        font-size: 0.8rem;
    }

    /* Widget Chat Assistant BiblioTech */
    .chat-card {
        border-radius: 12px;
        border: 1px solid rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .chat-header-bt {
        background-color: var(--bt-dark);
        color: #ffffff;
    }
    .chat-user {
        background-color: var(--bt-primary);
        color: #ffffff;
        border-radius: 12px 12px 0px 12px;
    }
    .chat-bot {
        background-color: #E9ECEF;
        color: var(--bt-dark);
        border-radius: 12px 12px 12px 0px;
    }
</style>

<div class="container py-4">
    <!-- En-tête / Recherche BiblioTech -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <span class="text-uppercase fw-bold text-muted small tracking-wider">Catalogue</span>
            <h1 class="fw-bold mb-2" style="color: var(--bt-dark);">Catalogue des ouvrages</h1>
            <p class="text-muted mb-4">Explorez, filtrez et gérez les ressources de la bibliothèque</p>

            <form action="{{ route('accueil') }}" method="GET" class="d-flex bg-white p-2 border rounded-3 shadow-sm">
                <input type="text" name="search" class="form-control form-control-lg border-0 shadow-none ps-3"
                       placeholder="Rechercher par titre, auteur ou ISBN..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-bt-primary btn-lg px-4 d-flex align-items-center me-1">
                    <i class="bi bi-search me-2"></i>Rechercher
                </button>
            </form>
            <div class="font-monospace small text-muted mt-3">
                <i class="bi bi-book me-1"></i>{{ $books->count() }} ouvrage(s) affiché(s)
            </div>
        </div>
    </div>

    <!-- Grille des livres -->
    <div class="row">
        @forelse($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card card-bibliotech h-100 p-3">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top rounded mb-3"
                             alt="Couverture de {{ $book->titre }}" style="height: 190px; object-fit: cover;">
                    @endif
                    
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Badge de disponibilité & Catégorie -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem;">
                                    {{ $book->categorie ?? 'GÉNÉRAL' }}
                                </small>
                                @if($book->disponible)
                                    <span class="badge-dispo d-inline-flex align-items-center">
                                        <i class="bi bi-check-circle-fill me-1"></i> Disponible
                                    </span>
                                @else
                                    <span class="badge-indispo d-inline-flex align-items-center">
                                        <i class="bi bi-x-circle-fill me-1"></i> Indisponible
                                    </span>
                                @endif
                            </div>

                            <!-- Titre & Auteur -->
                            <h5 class="fw-bold mb-1" style="color: var(--bt-dark);">{{ $book->titre }}</h5>
                            <p class="text-muted small mb-2">Par <strong>{{ $book->auteur }}</strong></p>
                            <p class="text-secondary small mb-3">{{ Str::limit($book->description, 110, '...') }}</p>
                        </div>

                        <!-- Pied de carte -->
                        <div class="pt-2 border-top d-flex justify-content-between align-items-center mt-2">
                            <a href="{{ route('books.show', $book->id) ?? '#' }}" class="fw-semibold text-decoration-none" style="color: var(--bt-primary);">
                                Voir la fiche &rarr;
                            </a>
                            <small class="text-muted font-monospace" style="font-size: 0.75rem;">1 exemplaire en rayon</small>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox text-muted display-4"></i>
                <p class="text-muted mt-3 fs-5">Aucun livre ne correspond à votre recherche.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Formulaire de contact -->
<section id="contact" class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-bibliotech p-4">
                <span class="text-uppercase fw-bold text-muted small tracking-wider mb-1">Contact</span>
                <h2 class="h4 fw-bold mb-1" style="color: var(--bt-dark);">Un problème ? Écrivez à l'administrateur</h2>
                <p class="text-muted small mb-4">Votre message sera transmis directement à l'équipe de la bibliothèque.</p>

                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="contact-name" class="form-label fw-medium">Nom</label>
                            <input type="text" name="name" id="contact-name" required
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $u ? $u->first_name . ' ' . $u->name : '') }}">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="contact-email" class="form-label fw-medium">Email</label>
                            <input type="email" name="email" id="contact-email" required
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $u ? $u->email : '') }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="contact-message" class="form-label fw-medium">Message</label>
                        <textarea name="message" id="contact-message" rows="4" required maxlength="2000"
                                  class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-bt-primary px-4">
                            <i class="bi bi-send me-1"></i>Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Widget Chat Assistant BiblioTech -->
<div class="position-fixed bottom-0 end-0 m-4" style="width: 340px; z-index: 1050;">
    <div class="card chat-card shadow-lg">
        <div class="chat-header-bt d-flex justify-content-between align-items-center py-2 px-3">
            <span class="fw-semibold small"><i class="bi bi-robot me-2" style="color: var(--bt-primary);"></i>Assistant BiblioTech</span>
            <span class="badge bg-success font-monospace" style="font-size: 0.65rem;">En ligne</span>
        </div>

        @auth
            <div class="card-body p-3" style="height: 220px; overflow-y: auto; background-color: #F8F9FA;" id="chat-box">
                <div class="d-flex justify-content-start mb-2">
                    <div class="chat-bot p-2 small" style="max-width: 85%;">
                        Bonjour ! Comment puis-je vous aider dans la gestion ou votre recherche aujourd'hui ?
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white p-2">
                <div class="input-group">
                    <input type="text" id="user-msg" maxlength="500" class="form-control form-control-sm border-0 bg-light"
                           placeholder="Posez une question...">
                    <button type="button" id="chat-send" class="btn btn-bt-primary btn-sm px-3" aria-label="Envoyer">
                        <i class="bi bi-send"></i>
                    </button>
                </div>
            </div>
        @else
            <div class="card-body p-3 small text-center bg-light">
                <p class="text-muted mb-2">Connectez-vous pour discuter avec l'assistant BiblioTech.</p>
                <a href="{{ route('login') }}" class="btn btn-bt-primary btn-sm">Se connecter</a>
            </div>
        @endauth
    </div>
</div>

@auth
<script>
(function () {
    const box = document.getElementById('chat-box');
    const input = document.getElementById('user-msg');
    const sendBtn = document.getElementById('chat-send');

    function addMessage(content, fromUser, isHtml) {
        const row = document.createElement('div');
        row.className = 'd-flex mb-2 ' + (fromUser ? 'justify-content-end' : 'justify-content-start');

        const bubble = document.createElement('div');
        bubble.className = 'p-2 small ' + (fromUser ? 'chat-user' : 'chat-bot');
        bubble.style.maxWidth = '85%';
        if (isHtml) { bubble.innerHTML = content; } else { bubble.textContent = content; }

        row.appendChild(bubble);
        box.appendChild(row);
        box.scrollTop = box.scrollHeight;
    }

    async function sendMessage() {
        const text = input.value.trim();
        if (text === '') return;

        addMessage(text, true, false);
        input.value = '';

        try {
            const response = await fetch("{{ route('chat.ask') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: text })
            });
            if (!response.ok) { throw new Error('HTTP ' + response.status); }
            const data = await response.json();
            addMessage(data.reply, false, true);
        } catch (error) {
            console.error('Erreur du chat :', error);
            addMessage("Désolé, une erreur est survenue. Réessayez dans un instant.", false, false);
        }
    }

    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); sendMessage(); }
    });
})();
</script>
@endauth
@endsection