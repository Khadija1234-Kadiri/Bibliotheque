
@extends('layouts.app')

@section('title', 'Gestion des utilisateurs - Biblio Tech')

@section('content')

    <h1 class="text-2xl font-bold text-slate-900 mb-6">
        Gestion des utilisateurs
    </h1>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Message de confirmation --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        Liste des utilisateurs
                    </h3>

                    <span class="text-sm text-gray-500">
                        Total : {{ $users->count() }} utilisateurs
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="p-3 border">ID</th>
                                <th class="p-3 border">Nom</th>
                                <th class="p-3 border">E-mail</th>
                                <th class="p-3 border">Rôle</th>
                                <th class="p-3 border">Date d'inscription</th>
                                <th class="p-3 border">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border">
                                        {{ $user->id }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $user->name }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $user->email }}
                                    </td>

                                    <td class="p-3 border">
                                        @if ($user->role === 'admin')
                                            <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-sm">
                                                Administrateur
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
                                                Membre
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-3 border">
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="p-3 border">
                                        @if ($user->role !== 'admin')
                                            <form
                                                action="{{ route('admin.users.destroy', $user) }}"
                                                method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700"
                                                >
                                                    Supprimer
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                Protégé
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-gray-500">
                                        Aucun utilisateur trouvé.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection
