@extends('layouts.app')
 
@section('title', 'Ajouter un livre - BiblioTech')
 
@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-custom p-4">
                <div class="eyebrow mb-1">Catalogue</div>
                <h2 class="mb-1">Ajouter un nouveau livre</h2>
                <p class="text-muted small mb-4">Renseignez les détails de l'ouvrage pour le publier dans le catalogue.</p>
 
                <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
 
                    <div class="mb-3">
                        <label for="titre" class="form-label fw-medium">Titre de l'ouvrage</label>
                        <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                               class="form-control py-2 @error('titre') is-invalid @enderror" placeholder="Ex : L'Étranger">
                        @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
 
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="auteur" class="form-label fw-medium">Auteur</label>
                            <input type="text" name="auteur" id="auteur" value="{{ old('auteur') }}" required
                                   class="form-control py-2 @error('auteur') is-invalid @enderror" placeholder="Ex : Albert Camus">
                            @error('auteur') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="categorie" class="form-label fw-medium">Catégorie</label>
                            <input type="text" name="categorie" id="categorie" value="{{ old('categorie') }}"
                                   class="form-control py-2 @error('categorie') is-invalid @enderror" placeholder="Ex : Roman">
                            @error('categorie') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
 
                    <div class="mb-3">
                        <label for="description" class="form-label fw-medium">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Résumé ou extrait de l'ouvrage...">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
 
                    <div class="mb-3">
                        <label for="image" class="form-label fw-medium">Couverture <span class="text-muted fw-normal">(optionnelle, 2 Mo max)</span></label>
                        <input type="file" name="image" id="image" accept="image/*"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
 
                    <div class="form-check mb-4">
                        <input type="hidden" name="disponible" value="0">
                        <input class="form-check-input" type="checkbox" name="disponible" id="disponible" value="1"
                               {{ old('disponible', '1') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="disponible">Disponible à l'emprunt</label>
                    </div>
 
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border px-4">Annuler</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection