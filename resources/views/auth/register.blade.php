@extends('layouts.app')

@section('title', 'Créer un compte – Biblio Tech')

@section('content')
    <div class="max-w-md mx-auto rounded-xl border border-stone-200 bg-white p-6 shadow-xs">
        <h1 class="text-xl font-semibold text-slate-900 mb-5">Créer un compte</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nom</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                >
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                >
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-700 focus:outline-none"
                >
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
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
                class="w-full rounded-lg bg-[#253746] py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition"
            >
                Créer mon compte
            </button>
        </form>
    </div>
@endsection