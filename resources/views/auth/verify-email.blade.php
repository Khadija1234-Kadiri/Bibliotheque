<x-guest-layout>
    <h1 class="mb-2 font-display text-2xl font-bold">Vérifiez votre e-mail</h1>
    <p class="mb-5 text-sm text-muted">
        Merci pour votre inscription ! Cliquez sur le lien que nous venons de vous envoyer par e-mail.
        Si vous ne l'avez pas reçu, nous pouvons vous en envoyer un autre.
    </p>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status status="Un nouveau lien de vérification vient d'être envoyé à votre adresse e-mail." />
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Renvoyer l'e-mail de vérification</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-navy underline hover:text-ink">Se déconnecter</button>
        </form>
    </div>
</x-guest-layout>
