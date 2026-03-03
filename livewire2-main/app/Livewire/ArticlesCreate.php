<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticlesCreate extends Component
{
    use WithFileUploads;

    public $title;
    public $body;
    public $image;

    protected $rules = [
        'title' => 'required|min:3',
        'body' => 'required',
        'image' => 'nullable|image|max:2048',
    ];

    public function store()
    {
        $this->validate();

        $path = $this->image
            ? $this->image->store('articles', 'public')
            : null;

        Article::create([
            'title' => $this->title,
            'body' => $this->body,
            'image' => $path,
        ]);

        return redirect()->route('articles.index');
    }

    public function render()
    {
        return view('livewire.articles-create');
    }
}
