@extends('layouts.app')

@section('title', ($book->exists ? 'Modifier' : 'Ajouter') . ' un livre – BiblioTech')

@section('content')
    @php
        $isEdit   = $book->exists;
        $coverSrc = $book->cover_path ? asset('storage/' . $book->cover_path) : null;
    @endphp

    {{-- ========== Fil d'Ariane + en-tête ========== --}}
    <nav class="text-sm text-muted" aria-label="Fil d'Ariane">
        <a href="{{ route('admin.dashboard') }}" class="hover:underline">Tableau de bord</a>
        <span class="mx-2">/</span>
        <span>{{ $isEdit ? 'Modifier un livre' : 'Nouveau livre' }}</span>
    </nav>

    <header class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div class="max-w-2xl">
            <p class="eyebrow mb-2">Administration / Catalogue</p>
            <h1 class="font-display text-3xl font-bold sm:text-4xl">
                {{ $isEdit ? 'Modifier le livre' : 'Ajouter un nouveau livre' }}
            </h1>
            <p class="mt-2 text-sm text-muted">
                {{ $isEdit
                    ? 'Modifiez les informations de cet ouvrage.'
                    : 'Renseignez les détails de l’ouvrage pour le publier dans le catalogue.' }}
            </p>
        </div>

        @if($isEdit)
            <a href="{{ route('books.show', $book) }}" class="btn btn-outline self-start sm:self-auto">Voir la fiche publique</a>
        @endif
    </header>

    {{-- Résumé des erreurs --}}
    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800" role="alert">
            <p class="font-semibold">Le formulaire contient {{ $errors->count() }} erreur(s) :</p>
            <ul class="mt-2 list-disc space-y-0.5 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('admin.books.update', $book) : route('admin.books.store') }}"
          method="POST" enctype="multipart/form-data" id="book-form" class="mt-8">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-[1fr_340px]">

            {{-- ================= COLONNE PRINCIPALE ================= --}}
            <div class="space-y-6">
                <section class="space-y-5 rounded-xl border border-gray-200 bg-white p-7 shadow-sm">
                    <div>
                        <h2 class="font-display text-xl font-bold">Informations générales</h2>
                        <p class="mt-1 text-sm text-muted">Les champs marqués d'un <span class="text-[#E13648]">*</span> sont obligatoires.</p>
                    </div>

                    <div>
                        <label for="title" class="label">Titre de l'ouvrage <span class="text-[#E13648]">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                               placeholder="Ex : L'Étranger" class="field">
                        @error('title') <p class="err">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="author" class="label">Auteur <span class="text-[#E13648]">*</span></label>
                            <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required
                                   placeholder="Ex : Albert Camus" class="field">
                            @error('author') <p class="err">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="category" class="label">Catégorie</label>
                            <input type="text" name="category" id="category" value="{{ old('category', $book->category) }}"
                                   placeholder="Ex : Roman" class="field">
                            @error('category') <p class="err">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="publisher" class="label">Éditeur</label>
                            <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}"
                                   placeholder="Ex : Gallimard" class="field">
                            @error('publisher') <p class="err">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="isbn" class="label">ISBN</label>
                            <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}"
                                   placeholder="Ex : 978-2-07-036822-8" maxlength="20" class="field font-mono">
                            @error('isbn') <p class="err">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <div class="flex items-baseline justify-between">
                            <label for="description" class="label">Description</label>
                            <span id="description-count" class="text-xs text-muted">0 caractère</span>
                        </div>
                        <textarea name="description" id="description" rows="7"
                                  placeholder="Résumé ou présentation de l'ouvrage…"
                                  class="field resize-y">{{ old('description', $book->description) }}</textarea>
                        @error('description') <p class="err">{{ $message }}</p> @enderror
                    </div>
                </section>
            </div>

            {{-- ================= COLONNE LATÉRALE ================= --}}
            <aside class="space-y-6 lg:self-start">

                {{-- Couverture --}}
                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="font-display text-lg font-bold">Couverture</h2>
                    <p class="mt-1 text-xs text-muted">Image, 2 Mo max.</p>

                    <label for="cover"
                           class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-[#F6F2EA] p-4 text-center transition hover:border-navy focus-within:border-navy">
                        <img id="cover-preview" src="{{ $coverSrc }}" alt="Aperçu de la couverture"
                             class="{{ $coverSrc ? '' : 'hidden' }} mb-3 h-52 w-auto rounded-md object-cover shadow-md">

                        <span id="cover-placeholder" class="{{ $coverSrc ? 'hidden' : '' }} flex flex-col items-center gap-2 py-6 text-muted">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-8 8"/></svg>
                            <span class="text-sm font-medium text-ink">Cliquez pour choisir une image</span>
                        </span>

                        <span id="cover-action" class="{{ $coverSrc ? '' : 'hidden' }} text-sm font-semibold text-navy underline">Changer l'image</span>

                        <input type="file" name="cover" id="cover" accept="image/*" class="sr-only">
                    </label>

                    <p id="cover-error" class="err hidden"></p>
                    @if($coverSrc) <p class="mt-2 text-xs text-muted">Laissez vide pour conserver l'ancienne couverture.</p> @endif
                    @error('cover') <p class="err">{{ $message }}</p> @enderror
                </section>

                {{-- Fichier --}}
                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="font-display text-lg font-bold">Fichier du livre</h2>
                    <p class="mt-1 text-xs text-muted">PDF ou EPUB, 20 Mo max.</p>

                    @if($book->file_path)
                        <p class="mt-3 text-xs text-muted">
                            Fichier actuel :
                            <span class="badge-ok font-mono">{{ basename($book->file_path) }}</span>
                        </p>
                    @endif

                    <label for="file"
                           class="mt-4 flex cursor-pointer items-center gap-3 rounded-lg border-2 border-dashed border-gray-300 bg-[#F6F2EA] p-4 transition hover:border-navy focus-within:border-navy">
                        <svg class="h-6 w-6 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/><path d="M14 3v5h5"/></svg>
                        <span class="min-w-0 text-sm">
                            <span id="file-name" class="block truncate font-medium">Choisir un fichier</span>
                            <span id="file-size" class="text-xs text-muted">.pdf ou .epub</span>
                        </span>
                        <input type="file" name="file" id="file" accept=".pdf,.epub" class="sr-only">
                    </label>

                    <p id="file-error" class="err hidden"></p>
                    @if($book->file_path) <p class="mt-2 text-xs text-muted">Laissez vide pour conserver l'ancien fichier.</p> @endif
                    @error('file') <p class="err">{{ $message }}</p> @enderror
                </section>

                {{-- Publication --}}
                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="font-display text-lg font-bold">Publication</h2>

                    <label for="is_available" class="mt-4 flex cursor-pointer items-center justify-between gap-4">
                        <span class="text-sm">
                            <span class="block font-medium">Livre disponible</span>
                            <span class="text-xs text-muted">Téléchargeable par les membres</span>
                        </span>

                        <input type="hidden" name="is_available" value="0">
                        <span class="relative inline-flex shrink-0">
                            <input type="checkbox" name="is_available" id="is_available" value="1" class="peer sr-only"
                                   {{ old('is_available', $book->exists ? ($book->is_available ? '1' : '0') : '1') == '1' ? 'checked' : '' }}>
                            <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-navy peer-focus-visible:ring-2 peer-focus-visible:ring-navy peer-focus-visible:ring-offset-2"></span>
                            <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5" style="pointer-events:none"></span>
                        </span>
                    </label>
                </section>
            </aside>
        </div>

        {{-- ================= ACTIONS ================= --}}
        <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-6">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Annuler</a>
            <button id="submit-btn" type="submit" class="btn btn-primary">
                {{ $isEdit ? 'Enregistrer les modifications' : 'Ajouter le livre' }}
            </button>
        </div>
    </form>

    <script>
        (function () {
            var MAX_COVER = 2 * 1024 * 1024;     // 2 Mo
            var MAX_FILE  = 20 * 1024 * 1024;    // 20 Mo

            function fmt(bytes) {
                return bytes > 1048576 ? (bytes / 1048576).toFixed(1) + ' Mo' : Math.round(bytes / 1024) + ' Ko';
            }
            function show(el, msg) { el.textContent = msg; el.classList.remove('hidden'); }
            function hide(el) { el.classList.add('hidden'); }

            // ----- Compteur de description -----
            var desc = document.getElementById('description');
            var descCount = document.getElementById('description-count');
            function updateDesc() {
                var n = desc.value.length;
                descCount.textContent = n + ' caractère' + (n > 1 ? 's' : '');
            }
            desc.addEventListener('input', updateDesc);
            updateDesc();

            // ----- Aperçu de la couverture -----
            var cover = document.getElementById('cover');
            var preview = document.getElementById('cover-preview');
            var coverErr = document.getElementById('cover-error');

            cover.addEventListener('change', function () {
                hide(coverErr);
                var f = cover.files[0];
                if (!f) return;

                if (f.size > MAX_COVER) {
                    cover.value = '';
                    show(coverErr, 'Image trop lourde (' + fmt(f.size) + '). Maximum : 2 Mo.');
                    return;
                }
                preview.src = URL.createObjectURL(f);
                preview.classList.remove('hidden');
                document.getElementById('cover-placeholder').classList.add('hidden');
                document.getElementById('cover-action').classList.remove('hidden');
            });

            // ----- Fichier du livre -----
            var file = document.getElementById('file');
            var fileErr = document.getElementById('file-error');

            file.addEventListener('change', function () {
                hide(fileErr);
                var f = file.files[0];
                if (!f) return;

                if (f.size > MAX_FILE) {
                    file.value = '';
                    document.getElementById('file-name').textContent = 'Choisir un fichier';
                    document.getElementById('file-size').textContent = '.pdf ou .epub';
                    show(fileErr, 'Fichier trop lourd (' + fmt(f.size) + '). Maximum : 20 Mo.');
                    return;
                }
                document.getElementById('file-name').textContent = f.name;
                document.getElementById('file-size').textContent = fmt(f.size);
            });

            // ----- Évite le double envoi -----
            document.getElementById('book-form').addEventListener('submit', function () {
                var btn = document.getElementById('submit-btn');
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
                btn.textContent = 'Enregistrement…';
            });
        })();
    </script>
@endsection