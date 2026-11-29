@extends('layouts.app')

@section('title', 'Mon profil – Biblio Tech')

@section('content')
    <div class="max-w-2xl space-y-6">
        <h1 class="text-2xl font-bold text-slate-900">Mon profil</h1>

        {{-- Informations personnelles --}}
        <section class="rounded-xl border border-stone-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-semibold text-slate-900 mb-4">Informations personnelles</h2>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nom</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', auth()->user()->name) }}"
                        required
                        class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', auth()->user()->email) }}"
                        required
                        class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-[#253746] px-5 py-2 text-sm font-medium text-white hover:bg-[#1b2934] transition"
                >
                    Enregistrer
                </button>
            </form>
        </section>

        {{-- Mot de passe --}}
        <section class="rounded-xl border border-stone-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-semibold text-slate-900 mb-4">Mot de passe</h2>

            <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe actuel</label>
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Nouveau mot de passe</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmation</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-[#253746] px-5 py-2 text-sm font-medium text-white hover:bg-[#1b2934] transition"
                >
                    Mettre à jour
                </button>
            </form>
        </section>

        {{-- Supprimer mon compte --}}
        <section class="rounded-xl border border-rose-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-semibold text-rose-700 mb-2">Supprimer mon compte</h2>
            <p class="text-sm text-slate-600 mb-4">
                Cette action est définitive. Vos données seront supprimées.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    onclick="return confirm('Confirmer la suppression définitive de votre compte ?')"
                    class="rounded-lg bg-rose-600 px-5 py-2 text-sm font-medium text-white hover:bg-rose-700 transition"
                >
                    Supprimer mon compte
                </button>
            </form>
        </section>
    </div>
@endsection