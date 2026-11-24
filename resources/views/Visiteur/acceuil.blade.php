@extends('layouts.app')
 
@section('title', 'Catalogue - BiblioTech')
 
@section('content')
@php $u = auth()->user(); @endphp
 
<div class="container py-3">
    <!-- En-tête / Recherche -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <div class="eyebrow mb-2">Catalogue</div>
            <h1 class="mb-2">Catalogue des ouvrages</h1>
            <p class="text-muted mb-4">Trouvez votre prochaine lecture en quelques clics</p>
 
            <form action="{{ route('accueil') }}" method="GET" class="d-flex bg-white p-2 border rounded">
                <input type="text" name="search" class="form-control form-control-lg border-0 shadow-none ps-3"
                       placeholder="Rechercher par titre ou auteur..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-lg px-4 d-flex align-items-center">
                    <i class="bi bi-search me-2"></i>Rechercher
                </button>
            </form>
            <div class="data-mono small text-muted mt-3">{{ $books->count() }} ouvrage(s) disponible(s)</div>
        </div>
    </div>
 
    <!-- Grille des livres -->
    <div class="row">
        @forelse($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card card-custom h-100">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top"
                             alt="Couverture de {{ $book->titre }}" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                            <h5 class="card-title mb-0">{{ $book->titre }}</h5>
                            <span class="status-chip status-up flex-shrink-0">Disponible</span>
                        </div>
                        <h6 class="card-subtitle mb-3 text-muted">Par {{ $book->auteur }}</h6>
                        <p class="card-text text-secondary small">{{ Str::limit($book->description, 120, '...') }}</p>
                    </div>
                    @if($book->categorie)
                        <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                            <span class="data-mono small text-muted"><i class="bi bi-tag me-1"></i>{{ $book->categorie }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox text-muted display-4"></i>
                <p class="text-muted mt-3">Aucun livre ne correspond à votre recherche.</p>
            </div>
        @endforelse
    </div>
</div>
 
<!-- Formulaire de contact (le chat y renvoie les visiteurs) -->
<section id="contact" class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-custom p-4">
                <div class="eyebrow mb-1">Contact</div>
                <h2 class="h4 mb-1">Un problème ? Écrivez à l'administrateur</h2>
                <p class="text-muted small mb-4">Votre message sera lu par l'équipe de la bibliothèque.</p>
 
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
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-1"></i>Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
 
<!-- Widget de chat -->
<div class="position-fixed bottom-0 end-0 m-4" style="width: 330px; z-index: 1050;">
    <div class="card card-custom overflow-hidden shadow">
        <div class="chat-header d-flex justify-content-between align-items-center py-2 px-3">
            <span class="fw-medium"><i class="bi bi-chat-dots me-2" style="color: var(--hc-accent);"></i>Chat intelligent</span>
            <span class="status-chip" style="color: var(--hc-accent); background: rgba(156, 144, 255, .15);">BiblioBot</span>
        </div>
 
        @auth
            <div class="card-body p-3" style="height: 220px; overflow-y: auto; background: var(--hc-bg);" id="chat-box">
                <div class="d-flex justify-content-start mb-2">
                    <div class="chat-bot p-2 small" style="max-width: 80%;">
                        Bonjour ! Comment puis-je vous aider dans votre recherche ?
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white p-2">
                <div class="input-group">
                    <input type="text" id="user-msg" maxlength="500" class="form-control form-control-sm border-0"
                           style="background: var(--hc-bg);" placeholder="Posez une question...">
                    <button type="button" id="chat-send" class="btn btn-primary btn-sm px-3" aria-label="Envoyer">
                        <i class="bi bi-send"></i>
                    </button>
                </div>
            </div>
        @else
            <div class="card-body p-3 small text-center" style="background: var(--hc-bg);">
                <p class="text-muted mb-2">Connectez-vous pour discuter avec BiblioBot.</p>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Se connecter</a>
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
 
    // Le texte de l'utilisateur est inséré en texte brut (jamais en HTML).
    // La réponse du serveur contient du HTML contrôlé (<strong>), le prénom y est déjà échappé.
    function addMessage(content, fromUser, isHtml) {
        const row = document.createElement('div');
        row.className = 'd-flex mb-2 ' + (fromUser ? 'justify-content-end' : 'justify-content-start');
 
        const bubble = document.createElement('div');
        bubble.className = 'p-2 small ' + (fromUser ? 'chat-user' : 'chat-bot');
        bubble.style.maxWidth = '80%';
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
 