<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Biblio Tech')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F6F2] text-[#1E293B] antialiased min-h-screen flex flex-col">

    <header class="bg-[#F7F6F2] border-b border-stone-200/80">
<div class="max-w-6xl mx-auto px-6 min-h-16 py-3 flex flex-wrap items-center justify-between gap-4">            <a href="{{ route('books.index') }}" class="text-lg font-semibold tracking-tight text-slate-900">
                Biblio Tech
            </a>

            @if(request()->is('admin*'))
            <nav class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium text-slate-700">                    <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-950">Tableau de bord</a>
                    <a href="{{ route('admin.books.index') }}" class="hover:text-slate-950">Livres</a>
                    <a href="{{ route('admin.users.index') }}" class="hover:text-slate-950">Utilisateurs</a>
                    <a href="{{ route('admin.messages.index') }}" class="hover:text-slate-950">Messages</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-600 hover:text-slate-950">Se déconnecter</button>
                    </form>
                </nav>
            @elseif(auth()->check())
                <nav class="flex items-center gap-6 text-sm font-medium text-slate-700">
                    <a href="{{ route('books.index') }}" class="hover:text-slate-950">Catalogue</a>
                    <a href="{{ route('contact.create') }}" class="hover:text-slate-950">Contact</a>
                    <a href="{{ route('chat.index') }}" class="hover:text-slate-950">Chat</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-slate-950">Mon profil</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-600 hover:text-slate-950">Se déconnecter</button>
                    </form>
                </nav>
            @else
                <nav class="flex items-center gap-6 text-sm font-medium text-slate-700">
                    <a href="{{ route('books.index') }}" class="hover:text-slate-950">Catalogue</a>
                    <a href="{{ route('login') }}" class="hover:text-slate-950">Se connecter</a>
                    <a href="{{ route('register') }}" class="hover:text-slate-950">Créer un compte</a>
                </nav>
            @endif
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-6 py-10">
        @if(session('success'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>