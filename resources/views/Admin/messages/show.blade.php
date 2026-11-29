
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Détails du message
            </h2>

            <a href="{{ route('chat.index') }}"
               class="text-blue-600 hover:underline">
                Retour aux messages
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="border-b pb-4 mb-5">
                    <h3 class="text-xl font-bold text-gray-800">
                        {{ $message->subject ?: 'Sans sujet' }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        De :
                        {{ $message->sender?->name ?? 'Utilisateur supprimé' }}
                    </p>

                    <p class="text-sm text-gray-500">
                        À :
                        {{ $message->receiver?->name ?? 'Destinataire non défini' }}
                    </p>

                    <p class="text-xs text-gray-400 mt-2">
                        {{ $message->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>

                <div class="bg-gray-50 rounded-lg p-5">
                    <h4 class="font-semibold text-gray-700 mb-3">
                        Contenu du message
                    </h4>

                    <p class="text-gray-700 whitespace-pre-line">
                        {{ $message->body }}
                    </p>
                </div>

                <div class="mt-6 flex justify-between items-center">
                    <span class="text-sm">
                        @if ($message->is_read)
                            <span class="text-green-600">Message lu</span>
                        @else
                            <span class="text-blue-600">Message non lu</span>
                        @endif
                    </span>

                    <a href="{{ route('chat.index') }}"
                       class="px-5 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800">
                        Retour
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
