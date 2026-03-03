<x-layout>
    <div class="container my-5 text-center">
        <h1 class="mb-4">Progetto Livewire CRUD</h1>

        <p class="mb-4">
            Gestione articoli con operazioni CRUD tramite Livewire
        </p>

        <a href="{{ route('articles.index') }}" class="btn btn-primary me-2">
            Vai agli articoli
        </a>

        <a href="{{ route('articles.create') }}" class="btn btn-success">
            Crea nuovo articolo
        </a>
    </div>
</x-layout>
