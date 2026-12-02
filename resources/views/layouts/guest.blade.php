<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts._head')
    <title>BiblioTech</title>
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-cream px-4 py-10 font-sans text-ink antialiased">
    <a href="{{ route('books.index') }}" class="mb-6 flex items-center gap-2.5 font-display text-xl font-bold text-ink">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-navy" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H2z"/><path d="M22 4h-7a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h8z"/>
            </svg>
        </span>
        BiblioTech
    </a>

    <div class="card w-full max-w-md p-6">
        {{ $slot }}
    </div>
</body>
</html>
