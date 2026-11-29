@extends('layouts.app')

@section('title', "Contacter l'administration – Biblio Tech")

@section('content')
    <div class="max-w-2xl">
        <h1 class="text-2xl font-bold text-slate-900">Contacter l'administration</h1>
        <p class="mt-1 text-sm text-slate-600 mb-6">
            Votre message est envoyé avec les coordonnées de votre compte.
        </p>

        <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="subject" class="block text-sm font-medium text-slate-800 mb-1.5">Sujet</label>
                <input
                    id="subject"
                    type="text"
                    name="subject"
                    value="{{ old('subject') }}"
                    required
                    placeholder="Objet de votre message"
                    class="w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-700 focus:outline-none"
                >
                @error('subject')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-slate-800 mb-1.5">Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    required
                    placeholder="Écrivez votre message..."
                    class="w-full rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-700 focus:outline-none"
                >{{ old('message') }}</textarea>
                @error('message')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-4 pt-1">
                <button
                    type="submit"
                    class="rounded-lg bg-[#253746] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition"
                >
                    Envoyer le message
                </button>

                <a href="{{ route('chat.index') }}" class="text-sm font-medium text-amber-800 underline hover:text-amber-950">
                    Ou discuter directement dans le chat
                </a>
            </div>
        </form>
    </div>
@endsection