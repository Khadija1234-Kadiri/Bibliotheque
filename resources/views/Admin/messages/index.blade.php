
@extends('layouts.app')

@section('title', 'Gestion des messages - Biblio Tech')

@section('content')

    <h1 class="text-2xl font-bold text-slate-900 mb-6">
        Gestion des messages
    </h1>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Message de confirmation --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-6">

                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        Boîte de réception
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Messages envoyés par les membres de la bibliothèque.
                    </p>
                </div>

                @forelse ($messages as $message)

                    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4
                        {{ $message->is_read ? 'border-gray-300' : 'border-blue-500' }}">

                        {{-- Informations sur le message --}}
                        <div class="flex flex-col md:flex-row md:justify-between gap-3">

                            <div>
                                <h3 class="font-bold text-gray-800">
                                    {{ $message->subject ?: 'Sans sujet' }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    De :
                                    {{ $message->sender?->name ?? 'Utilisateur supprimé' }}
                                    ({{ $message->sender?->email ?? 'E-mail indisponible' }})
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $message->created_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>

                            <div>
                                @if ($message->is_read)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                                        Lu
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
                                        Non lu
                                    </span>
                                @endif
                            </div>

                        </div>

                        {{-- Contenu --}}
                        <div class="mt-5 p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-700 whitespace-pre-line">
                                {{ $message->body }}
                            </p>
                        </div>

                        {{-- Marquer comme lu --}}
                        @if (! $message->is_read)
                            <form
                                action="{{ route('admin.messages.read', $message) }}"
                                method="POST"
                                class="mt-4"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="text-blue-600 hover:underline text-sm"
                                >
                                    Marquer comme lu
                                </button>
                            </form>
                        @endif

                        {{-- Répondre --}}
                        <div class="mt-5 border-t pt-5">
                            <h4 class="font-semibold text-gray-800 mb-3">
                                Répondre au membre
                            </h4>

                            <form
                                action="{{ route('admin.messages.reply', $message) }}"
                                method="POST"
                            >
                                @csrf

                                <textarea
                                    name="body"
                                    rows="3"
                                    required
                                    maxlength="2000"
                                    placeholder="Écrivez votre réponse..."
                                    class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                >{{ old('body') }}</textarea>

                                @error('body')
                                    <p class="text-red-600 text-sm mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <button
                                    type="submit"
                                    class="mt-3 px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                                >
                                    Envoyer la réponse
                                </button>
                            </form>
                        </div>

                    </div>

                @empty
                    <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                        <p class="text-gray-500">
                            Aucun message reçu pour le moment.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
@endsection
