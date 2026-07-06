<?php

use App\Livewire\ArticleIndex;
use App\Livewire\CreateArticle;
use App\Livewire\Search;
use App\Livewire\ShowArticle;
use App\Models\Article;
use Illuminate\Support\Facades\Route;

Route::get('/articles/{article}', ShowArticle::class);

Route::get('/', ArticleIndex::class);

Route::get('/admin/articles/create', CreateArticle::class);
