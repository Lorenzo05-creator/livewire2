@php use Illuminate\Support\Facades\Storage; @endphp

<div class="container my-5">

    <h2 class="mb-4">Modifica articolo</h2>

    <form wire:submit.prevent="update">

        <div class="mb-3">
            <label class="form-label">Titolo</label>
            <input type="text"
                   wire:model="title"
                   class="form-control">
            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Contenuto</label>
            <textarea wire:model="body"
                      class="form-control"
                      rows="4"></textarea>
            @error('body')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Immagine attuale --}}
        @if ($article->image)
            <div class="mb-3">
                <p class="mb-1">Immagine attuale:</p>
                <img src="{{ Storage::url($article->image) }}"
                     width="200">
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Nuova immagine (opzionale)</label>
            <input type="file"
                   wire:model="image"
                   class="form-control">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Preview nuova immagine --}}
        @if ($image)
            <div class="mb-3">
                <p class="mb-1">Nuova anteprima:</p>
                <img src="{{ $image->temporaryUrl() }}" width="200">
            </div>
        @endif

        <button class="btn btn-warning mt-3">
            Aggiorna articolo
        </button>

    </form>
</div>
