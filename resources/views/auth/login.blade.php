@extends('layouts.app')

@section('title', 'Se connecter – Biblio Tech')

@section('content')
    <div class="max-w-md mx-auto">
        @if(!empty($targetBookTitle))
            <p class="mb-4 text-sm text-slate-700">
                Connectez-vous pour télécharger &laquo; {{ $targetBookTitle }} &raquo;.
            </p>
        @endif

        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-xs">
            <h1 class="text-xl font-semibold text-slate-900 mb-5">Se connecter</h1>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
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

                @if(Route::has('password.request'))
                    <div class="text-right">
                        <a href="{{ route('password.request') }}" class="text-xs text-slate-600 hover:text-slate-900 underline">
                            Mot de passe oublié ?
                        </a>
                    </div>
                @endif

                <button
                    type="submit"
                    class="w-full rounded-lg bg-[#253746] py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition"
                >
                    Se connecter
                </button>
            </form>
        </div>
    </div>
@endsection