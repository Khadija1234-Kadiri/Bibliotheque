
@extends('layouts.app')

@section('title', ($book->exists ? 'Modifier' : 'Ajouter') . ' un livre - BiblioTech')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom p-4">

                <div class="eyebrow mb-1">Administration / Catalogue</div>

                <h2 class="mb-1">
                    {{ $book->exists ? 'Modifier le livre' : 'Ajouter un nouveau livre' }}
                </h2>

                <p class="text-muted small mb-4">
                    {{ $book->exists
                        ? 'Modifiez les informations de cet ouvrage.'
                        : 'Renseignez les détails de l’ouvrage pour le publier dans le catalogue.' }}
                </p>

                <form action="{{ $book->exists
                    ? route('admin.books.update', $book)
                    : route('admin.books.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @if($book->exists)
                        @method('PUT')
                    @endif

                    <!-- Titre -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-medium">
                            Titre de l'ouvrage *
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title', $book->title) }}"
                               required
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Ex : L'Étranger">

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Auteur et catégorie -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label fw-medium">
                                Auteur *
                            </label>

                            <input type="text"
                                   name="author"
                                   id="author"
                                   value="{{ old('author', $book->author) }}"
                                   required
                                   class="form-control @error('author') is-invalid @enderror"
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
                                   value="{{ old('category', $book->category) }}"
                                   class="form-control @error('category') is-invalid @enderror"
                                   placeholder="Ex : Roman">

                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Éditeur et ISBN -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="publisher" class="form-label fw-medium">
                                Éditeur
                            </label>

                            <input type="text"
                                   name="publisher"
                                   id="publisher"
                                   value="{{ old('publisher', $book->publisher) }}"
                                   class="form-control @error('publisher') is-invalid @enderror"
                                   placeholder="Ex : Gallimard">

                            @error('publisher')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label fw-medium">
                                ISBN
                            </label>

                            <input type="text"
                                   name="isbn"
                                   id="isbn"
                                   value="{{ old('isbn', $book->isbn) }}"
                                   class="form-control @error('isbn') is-invalid @enderror"
                                   placeholder="Ex : 9782070360024">

                            @error('isbn')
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
                                  placeholder="Résumé ou présentation de l'ouvrage...">{{ old('description', $book->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Couverture -->
                    <div class="mb-3">
                        <label for="cover" class="form-label fw-medium">
                            Couverture
                            <span class="text-muted fw-normal">
                                (JPG, PNG, etc. - 2 Mo maximum)
                            </span>
                        </label>

                        @if($book->cover_path)
                            <div class="mb-2">
                                <p class="small text-muted mb-1">Couverture actuelle :</p>

                                <img src="{{ $book->cover_url }}"
                                     alt="Couverture de {{ $book->title }}"
                                     style="max-width: 130px; max-height: 180px; object-fit: cover;"
                                     class="rounded border">
                            </div>
                        @endif

                        <input type="file"
                               name="cover"
                               id="cover"
                               accept="image/*"
                               class="form-control @error('cover') is-invalid @enderror">

                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($book->cover_path)
                            <small class="text-muted">
                                Laissez vide pour conserver l'ancienne couverture.
                            </small>
                        @endif
                    </div>

                    <!-- Fichier PDF / EPUB -->
                    <div class="mb-3">
                        <label for="file" class="form-label fw-medium">
                            Fichier du livre
                            <span class="text-muted fw-normal">
                                (PDF ou EPUB - 20 Mo maximum)
                            </span>
                        </label>

                        @if($book->file_path)
                            <div class="mb-2">
                                <p class="small text-muted mb-1">
                                    Un fichier est déjà enregistré :
                                </p>

                                <span class="badge bg-success">
                                    {{ basename($book->file_path) }}
                                </span>
                            </div>
                        @endif

                        <input type="file"
                               name="file"
                               id="file"
                               accept=".pdf,.epub"
                               class="form-control @error('file') is-invalid @enderror">

                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($book->file_path)
                            <small class="text-muted">
                                Laissez vide pour conserver l'ancien fichier.
                            </small>
                        @endif
                    </div>

                    <!-- Disponibilité -->
                    <div class="form-check mb-4">
                        <input type="hidden" name="is_available" value="0">

                        <input class="form-check-input"
                               type="checkbox"
                               name="is_available"
                               id="is_available"
                               value="1"
                               {{ old('is_available', $book->is_available ? '1' : '0') == '1' ? 'checked' : '' }}>

                        <label class="form-check-label" for="is_available">
                            Livre disponible au téléchargement
                        </label>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-light border px-4">
                            Annuler
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>

                            {{ $book->exists ? 'Enregistrer les modifications' : 'Ajouter le livre' }}
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
