@extends('layouts.app')

@section('title', 'Tableau de bord – Biblio Tech')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Tableau de bord</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">MEMBRES</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $membersCount ?? '[nombre]' }}</p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">LIVRES</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $booksCount ?? '[nombre]' }}</p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">MESSAGES NON LUS</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $unreadMessagesCount ?? '[nombre]' }}</p>
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Catalogue des ouvrages</h2>
            <a
                href="{{ route('admin.books.create') }}"
                class="rounded-lg bg-[#253746] px-4 py-2 text-sm font-medium text-white hover:bg-[#1b2934] transition"
            >
                + Ajouter un livre
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 text-xs font-semibold text-slate-600">
                        <th class="py-3 pr-4">Titre</th>
                        <th class="py-3 px-4">Auteur</th>
                        <th class="py-3 px-4">Statut</th>
                        <th class="py-3 pl-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-sm">
                    @forelse($books as $book)
                        <tr>
                            <td class="py-3.5 pr-4 font-semibold text-slate-900">{{ $book->title }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $book->author }}</td>
                            <td class="py-3.5 px-4">
                                @if($book->is_available)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                        Disponible
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-medium text-stone-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-stone-400"></span>
                                        Indisponible
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                                <a
                                    href="{{ route('admin.books.edit', $book) }}"
                                    class="inline-block rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-800 hover:bg-stone-50"
                                >
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        onclick="return confirm('Supprimer cet ouvrage ?')"
                                        class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100"
                                    >
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-500">Aucun livre enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection