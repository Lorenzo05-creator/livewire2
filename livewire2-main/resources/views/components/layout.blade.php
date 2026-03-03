<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Livewire CRUD</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light px-3">
    <a class="navbar-brand" href="{{ route('home') }}">Home</a>

    <div class="navbar-nav">
        <a class="nav-link" href="{{ route('articles.index') }}">Articoli</a>
        <a class="nav-link" href="{{ route('articles.create') }}">Crea articolo</a>
    </div>
</nav>

    {{ $slot }}

    @livewireScripts
</body>
</html>
