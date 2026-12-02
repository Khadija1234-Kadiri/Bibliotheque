<x-guest-layout>
    <h1 class="mb-2 font-display text-2xl font-bold">Confirmer le mot de passe</h1>
    <p class="mb-5 text-sm text-muted">Zone sécurisée : confirmez votre mot de passe avant de continuer.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="w-full">Confirmer</x-primary-button>
    </form>
</x-guest-layout>
