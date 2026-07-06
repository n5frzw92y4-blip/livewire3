<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use Livewire\Attributes\Validate;
use App\Models\Article;

class ArticleForm extends Form
{
    #[Validate('required|min:5')]
    public $title = '';

    #[Validate('required')]
    public $content = '';

    #[Validate('required')]
    public $category = 'news';

    #[Validate('array')]
    public $tags = [];

    #[Validate('boolean')]
    public $published = false;

    public function store()
    {
        $this->validate();

        Article::create($this->all());

        $this->reset();
    }
}
