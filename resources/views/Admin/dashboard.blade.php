@extends('layouts.app')
 
@section('title', 'Gestion des livres - BiblioTech')
 
@section('content')
@php
    $total = $books->count();
    $disponibles = $books->where('disponible', true)->count();
    $empruntes = $total - $disponibles;
@endphp
 
<div class="container py-3">
    <!-- En-tête admin -->
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <div class="eyebrow mb-1">Administration</div>
            <h1 class="h2 mb-1">Gestion des livres</h1>
            <p class="text-muted small mb-0">Espace d'administration du catalogue</p>
        </div>
        <a href="{{ route('admin.books.ajouter') }}" class="btn btn-primary px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Ajouter un livre
        </a>
    </div>
 
    <!-- Indicateurs -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-3">
                <div class="eyebrow mb-1">Total</div>
                <div class="data-mono fs-3">{{ $total }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-3">
                <div class="eyebrow mb-1" style="color: var(--hc-up);">Disponibles</div>
                <div class="data-mono fs-3">{{ $disponibles }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-3">
                <div class="eyebrow mb-1" style="color: var(--hc-down);">Empruntés</div>
                <div class="data-mono fs-3">{{ $empruntes }}</div>
            </div>
        </div>
    </div>
 
    <!-- Tableau de gestion -->
    <div class="card card-custom overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Titre</th>
                            <th>Auteur</th>
                            <th>Catégorie</th>
                            <th>Statut</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $book->titre }}</td>
                                <td class="text-secondary">{{ $book->auteur }}</td>
                                <td class="data-mono small text-muted">{{ $book->categorie ?? '-' }}</td>
                                <td>
                                    @if($book->disponible)
                                        <span class="status-chip status-up">Disponible</span>
                                    @else
                                        <span class="status-chip status-down">Emprunté</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.books.update', $book) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="disponible" value="{{ $book->disponible ? 0 : 1 }}">
                                        <button type="submit" class="btn btn-outline-primary btn-sm">
                                            {{ $book->disponible ? 'Marquer emprunté' : 'Marquer disponible' }}
                                        </button>
                                    </form>
 
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Supprimer définitivement ce livre ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash me-1"></i>Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Aucun livre enregistré pour le moment.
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