<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;

class ArticlesIndex extends Component
{
    public function delete($id)
    {
        $article = Article::findOrFail($id);

        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();
    }

    public function render()
    {
        $articles = Article::all();
        return view('livewire.articles-index', compact('articles'));
    }
}
