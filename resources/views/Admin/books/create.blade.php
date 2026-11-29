
@extends('layouts.app')

@section('title', 'Ajouter un livre - BiblioTech')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-custom p-4">

                <div class="eyebrow mb-1">Catalogue</div>

                <h2 class="mb-1">Ajouter un nouveau livre</h2>

                <p class="text-muted small mb-4">
                    Renseignez les détails de l'ouvrage pour le publier dans le catalogue.
                </p>

                <form action="{{ route('admin.books.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- Titre -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-medium">
                            Titre de l'ouvrage
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title') }}"
                               required
                               class="form-control py-2 @error('title') is-invalid @enderror"
                               placeholder="Ex : L'Étranger">

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Auteur et catégorie -->
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label fw-medium">
                                Auteur
                            </label>

                            <input type="text"
                                   name="author"
                                   id="author"
                                   value="{{ old('author') }}"
                                   required
                                   class="form-control py-2 @error('author') is-invalid @enderror"
                                   placeholder="Ex : Albert Camus">

                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label fw-medium">
                                Catégorie
                            </label>

                            <input type="text"
                                   name="category"
                                   id="category"
                                   value="{{ old('category') }}"
                                   class="form-control py-2 @error('category') is-invalid @enderror"
                                   placeholder="Ex : Roman">

                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-medium">
                            Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Résumé ou extrait de l'ouvrage...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Couverture -->
                    <div class="mb-3">
                        <label for="cover" class="form-label fw-medium">
                            Couverture
                            <span class="text-muted fw-normal">
                                (optionnelle, 2 Mo max)
                            </span>
                        </label>

                        <input type="file"
                               name="cover"
                               id="cover"
                               accept="image/*"
                               class="form-control @error('cover') is-invalid @enderror">

                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Fichier PDF ou EPUB -->
                    <div class="mb-3">
                        <label for="file" class="form-label fw-medium">
                            Fichier à télécharger
                            <span class="text-muted fw-normal">
                                (PDF ou EPUB, 20 Mo max, optionnel)
                            </span>
                        </label>

                        <input type="file"
                               name="file"
                               id="file"
                               accept=".pdf,.epub"
                               class="form-control @error('file') is-invalid @enderror">

                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Disponibilité -->
                    <div class="form-check mb-4">

                        <input type="hidden" name="is_available" value="0">

                        <input class="form-check-input"
                               type="checkbox"
                               name="is_available"
                               id="is_available"
                               value="1"
                               {{ old('is_available', '1') == '1' ? 'checked' : '' }}>

                        <label class="form-check-label" for="is_available">
                            Livre disponible au téléchargement
                        </label>

                    </div>

                    <!-- Boutons -->
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-light border px-4">
                            Annuler
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>
                            Enregistrer
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
