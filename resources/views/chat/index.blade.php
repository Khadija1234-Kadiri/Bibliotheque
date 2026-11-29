
@extends('layouts.app')

@section('title', "Chat avec l'administration – Biblio Tech")

@section('content')

    <div class="max-w-5xl mx-auto">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">
                Chat avec l'administration
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Échangez directement avec l'équipe de la bibliothèque.
            </p>
        </div>

        

        {{-- Messages d'erreur --}}
        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Erreurs de validation --}}
        @error('body')
            <div class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-800">
                {{ $message }}
            </div>
        @enderror

        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm space-y-6">

            {{-- Zone de conversation --}}
            <div class="space-y-4 max-h-[420px] overflow-y-auto pr-2">

                @forelse ($messages as $message)

                    @if ($message->sender_id === auth()->id())

                        {{-- Message envoyé par le membre --}}
                        <div class="flex justify-end">
                            <div class="max-w-md">
                                <div class="rounded-xl bg-[#253746] px-4 py-3 text-sm text-white">
                                    {{ $message->body }}
                                </div>

                                <p class="text-right text-xs text-slate-400 mt-1">
                                    Vous · {{ $message->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>

                    @else

                        {{-- Message envoyé par l'administration --}}
                        <div class="flex justify-start">
                            <div class="max-w-md">
                                <div class="rounded-xl bg-[#EFECE6] px-4 py-3 text-sm text-slate-800">
                                    {{ $message->body }}
                                </div>

                                <p class="text-left text-xs text-slate-400 mt-1">
                                    Administration · {{ $message->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>

                    @endif

                @empty

                    <div class="py-12 text-center">
                        <p class="text-slate-500 text-sm">
                            Aucun message pour le moment.
                        </p>

                        <p class="text-slate-400 text-xs mt-2">
                            Envoyez votre premier message à l'administration.
                        </p>
                    </div>

                @endforelse

            </div>

            {{-- Formulaire d'envoi --}}
            <form
                method="POST"
                action="{{ route('chat.store') }}"
                class="flex items-center gap-3 pt-5 border-t border-stone-100"
            >
                @csrf

                <input
                    type="text"
                    name="body"
                    value="{{ old('body') }}"
                    required
                    maxlength="2000"
                    placeholder="Écrire un message..."
                    class="flex-1 rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-700 focus:outline-none"
                >

                <button
                    type="submit"
                    class="rounded-lg bg-[#253746] px-6 py-3 text-sm font-medium text-white hover:bg-[#1b2934] transition"
                >
                    Envoyer
                </button>

            </form>

        </div>

    </div>

@endsection
