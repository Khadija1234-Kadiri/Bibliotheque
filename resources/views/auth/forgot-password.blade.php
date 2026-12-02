<x-guest-layout>
    <h1 class="mb-2 font-display text-2xl font-bold">Mot de passe oublié</h1>
    <p class="mb-5 text-sm text-muted">
        Indiquez votre adresse e-mail : nous vous enverrons un lien pour choisir un nouveau mot de passe.
    </p>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="E-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">Envoyer le lien de réinitialisation</x-primary-button>
    </form>
</x-guest-layout>
