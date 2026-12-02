<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts._head')
    <title>@yield('title', 'BiblioTech')</title>
</head>
<body class="flex min-h-screen flex-col bg-cream font-sans text-ink antialiased">
    @php
        $authUser = auth()->user();
        $isAdmin  = $authUser && $authUser->isAdmin();
        $link = fn (bool $active) => $active
            ? 'border-b-2 border-terra pb-1 text-white'
            : 'text-[#D5DCE3] hover:text-white';
    @endphp

    <header class="bg-navy text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-3.5">
            <a href="{{ route('books.index') }}" class="flex items-center gap-2.5 font-display text-lg font-bold">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2F4052" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H2z"/><path d="M22 4h-7a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h8z"/>
                    </svg>
                </span>
                BiblioTech
            </a>

            @if($isAdmin)
                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="{{ $link(request()->routeIs('admin.dashboard')) }}">Tableau de bord</a>
                    <a href="{{ route('admin.books.index') }}" class="{{ $link(request()->routeIs('admin.books.*')) }}">Livres</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ $link(request()->routeIs('admin.users.*')) }}">Utilisateurs</a>
                    <a href="{{ route('admin.messages.index') }}" class="{{ $link(request()->routeIs('admin.messages.*')) }}">Messages</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost">Se déconnecter</button>
                    </form>
                </nav>
            @elseif($authUser)
                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                    <a href="{{ route('books.index') }}" class="{{ $link(request()->routeIs('books.*')) }}">Catalogue</a>
                    <a href="{{ route('contact.create') }}" class="{{ $link(request()->routeIs('contact.*')) }}">Contact</a>
                    <a href="{{ route('chat.index') }}" class="{{ $link(request()->routeIs('chat.*')) }}">Chat</a>
                    <a href="{{ route('profile.edit') }}" class="{{ $link(request()->routeIs('profile.*')) }}">Mon profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost">Se déconnecter</button>
                    </form>
                </nav>
            @else
                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                    <a href="{{ route('books.index') }}" class="{{ $link(request()->routeIs('books.*')) }}">Catalogue</a>
                    <a href="{{ route('login') }}" class="btn btn-ghost">Se connecter</a>
                    <a href="{{ route('register') }}" class="btn btn-light">Créer un compte</a>
                </nav>
            @endif
        </div>
    </header>

    @hasSection('hero')
        @yield('hero')
    @endif

    <main class="mx-auto w-full max-w-6xl flex-1 px-6 py-10">
        @if(session('success'))
            <div class="mb-6 rounded-lg border border-[#B7DEC9] bg-[#E4F3EB] px-4 py-3 text-sm text-[#0F6B41]" role="status">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
