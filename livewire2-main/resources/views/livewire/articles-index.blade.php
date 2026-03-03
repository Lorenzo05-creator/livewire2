@php use Illuminate\Support\Facades\Storage; @endphp

<div class="container my-5">

    <h2 class="mb-4">Tutti gli articoli</h2>

    <a href="{{ route('articles.create') }}"
       class="btn btn-primary mb-3">
        Nuovo articolo
    </a>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>Titolo</th>
                <th>Immagine</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($articles as $article)
                <tr>
                    <td>{{ $article->title }}</td>

                    <td class="text-center">
                        @if ($article->image)
                            <img src="{{ Storage::url($article->image) }}"
                                 width="80">
                        @else
                            —
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('articles.edit', $article->id) }}"
                           class="btn btn-warning btn-sm">
                            Modifica
                        </a>

                        <button wire:click="delete({{ $article->id }})"
                                class="btn btn-danger btn-sm">
                            Elimina
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
