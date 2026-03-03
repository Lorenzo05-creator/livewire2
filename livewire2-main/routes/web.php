<?php

use Illuminate\Support\Facades\Route;
use App\Models\Article;

Route::get('/', fn () => view('home'))->name('home');

Route::get('/articles', fn () => view('articles.index'))->name('articles.index');
Route::get('/articles/create', fn () => view('articles.create'))->name('articles.create');
Route::get('/articles/{article}/edit', fn (Article $article) => view('articles.edit', compact('article')))
    ->name('articles.edit');

