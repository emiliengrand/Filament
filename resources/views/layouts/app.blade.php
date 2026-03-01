<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-stone-900 text-gray-100" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    {{-- HEADER --}}
    <header class="bg-stone-900">
        <div class="mx-auto flex max-w-8xl items-center justify-between px-8 py-6">
            <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight text-gray-100">
                MyEvents
            </a>

            <nav class="flex items-center gap-12 text-sm font-medium">
                <a href="{{ url('/') }}" class="text-gray-400 hover:text-lime-300 transition">Accueil</a>
                <a href="{{ url('/events') }}" class="text-gray-400 hover:text-lime-300 transition">Événements</a>
                <a href="{{ url('/admin') }}"
                class="inline-block bg-lime-300 px-4 py-2 text-xs font-semibold text-black transition hover:bg-lime-700">
                    Admin
                </a>
            </nav>
        </div>
    </header>

    {{-- CONTENU --}}
    <main class="mx-auto max-w-8xl px-8 py-8">
        @yield('content')
    </main>

</body>
</html>