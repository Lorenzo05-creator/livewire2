<div class="container my-5">

    <h2 class="mb-4">Crea nuovo articolo</h2>

    <form wire:submit.prevent="store">

        <div class="mb-3">
            <label class="form-label">Titolo</label>
            <input type="text"
                   wire:model="title"
                   class="form-control"
                   placeholder="Titolo articolo">
            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Contenuto</label>
            <textarea wire:model="body"
                      class="form-control"
                      rows="4"
                      placeholder="Testo dell'articolo"></textarea>
            @error('body')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Immagine</label>
            <input type="file"
                   wire:model="image"
                   class="form-control">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Preview immagine prima del salvataggio --}}
        @if ($image)
            <div class="mb-3">
                <p class="mb-1">Anteprima:</p>
                <img src="{{ $image->temporaryUrl() }}" width="200">
            </div>
        @endif

        <button class="btn btn-success mt-3">
            Salva articolo
        </button>

    </form>
</div>
