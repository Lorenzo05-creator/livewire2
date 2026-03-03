<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class ArticlesEdit extends Component
{
    use WithFileUploads;

    public Article $article;
    public $title;
    public $body;
    public $image;

    public function mount(Article $article)
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->body = $article->body;
    }

    public function update()
    {
        $this->validate([
            'title' => 'required|min:3',
            'body' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($this->image) {
            if ($this->article->image) {
                Storage::disk('public')->delete($this->article->image);
            }

            $this->article->image = $this->image->store('articles', 'public');
        }

        $this->article->update([
            'title' => $this->title,
            'body' => $this->body,
        ]);

        return redirect()->route('articles.index');
    }

    public function render()
    {
        return view('livewire.articles-edit');
    }
}
