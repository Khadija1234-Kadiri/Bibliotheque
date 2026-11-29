<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblio Tech</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F6F2] text-[#1E293B] antialiased min-h-screen flex flex-col items-center justify-center px-4 py-10">
    <a href="{{ route('books.index') }}" class="mb-6 text-lg font-semibold tracking-tight text-slate-900">Biblio Tech</a>

    <div class="w-full max-w-md rounded-xl border border-stone-200 bg-white p-6 shadow-xs">
        {{ $slot }}
    </div>
</body>
</html>
